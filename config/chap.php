<?php

return [

    /*
    | URL publique des fichiers (storage). Si vide, utilise APP_URL.
    | À renseigner en prod si l’API est servie sous un domaine différent des assets
    | (ex. CDN) ou pour corriger les logos/images enregistrés avec une URL localhost.
    */
    'public_url' => env('CHAP_PUBLIC_URL'),

    'pagination' => [
        'per_page' => (int) env('ADMIN_PER_PAGE', 15),
    ],

    /*
    | Montants stockés en F CFA (XOF). Taux indicatif pour affichage €.
    | 1 EUR ≈ 655,957 F CFA (zone UEMOA, indicatif).
    */
    'currency' => [
        'cfa_per_eur' => (float) env('CFA_PER_EUR', 655.957),
        /** Afficher l’équivalent en euros à côté du CFA (désactivé par défaut : évite « 0,00 F CFA · 0,00 € »). */
        'show_eur' => filter_var(env('CHAP_SHOW_EUR', false), FILTER_VALIDATE_BOOL),
    ],

];
