<?php

namespace App\Observers;

use App\Models\CommandesMagasin;
use App\Services\InAppNotificationService;

class CommandesMagasinObserver
{
    public function updated(CommandesMagasin $commande): void
    {
        if (! $commande->wasChanged('statut')) {
            return;
        }

        $label = InAppNotificationService::labelCommandeStatut($commande->statut);

        InAppNotificationService::notify(
            $commande->user_id,
            'commande_status',
            'Mise à jour de votre commande',
            'Commande #'.$commande->id.' : statut « '.$label.' ».',
            [
                'commande_id' => $commande->id,
                'statut' => $commande->statut,
            ],
        );
    }
}
