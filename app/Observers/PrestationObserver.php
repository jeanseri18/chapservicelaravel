<?php

namespace App\Observers;

use App\Models\Prestation;
use App\Services\InAppNotificationService;

class PrestationObserver
{
    public function created(Prestation $prestation): void
    {
        $prestation->loadMissing('service', 'serviceOffre');
        $serviceName = $prestation->service?->nom ?? 'Service';

        InAppNotificationService::notify(
            $prestation->user_id,
            'prestation_created',
            'Demande de prestation enregistrée',
            'Votre demande pour « '.$serviceName.' » a bien été enregistrée.',
            ['prestation_id' => $prestation->id],
        );
    }

    public function updated(Prestation $prestation): void
    {
        if (! $prestation->wasChanged('statut')) {
            return;
        }

        $prestation->loadMissing('service');
        $serviceName = $prestation->service?->nom ?? 'Service';
        $label = InAppNotificationService::labelPrestationStatut($prestation->statut);

        InAppNotificationService::notify(
            $prestation->user_id,
            'prestation_status',
            'Mise à jour de votre prestation',
            '« '.$serviceName.' » : nouveau statut « '.$label.' ».',
            [
                'prestation_id' => $prestation->id,
                'statut' => $prestation->statut,
            ],
        );
    }
}
