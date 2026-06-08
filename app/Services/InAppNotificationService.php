<?php

namespace App\Services;

use App\Models\UserNotification;

class InAppNotificationService
{
    public static function notify(
        int $userId,
        string $type,
        string $title,
        ?string $body = null,
        ?array $data = null,
    ): void {
        UserNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }

    public static function labelPrestationStatut(string $statut): string
    {
        return match (mb_strtolower(trim($statut))) {
            'en_attente' => 'En attente',
            'validée', 'validee' => 'Validée',
            'refusée', 'refusee' => 'Refusée',
            'en_cours' => 'En cours',
            'terminée', 'terminee' => 'Terminée',
            'annulée', 'annulee' => 'Annulée',
            default => $statut,
        };
    }

    public static function labelCommandeStatut(string $statut): string
    {
        return match (mb_strtolower(trim($statut))) {
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'livrée', 'livree' => 'Livrée',
            'annulée', 'annulee' => 'Annulée',
            default => $statut,
        };
    }
}
