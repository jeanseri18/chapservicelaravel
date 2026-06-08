<?php

namespace App\Providers;

use App\Models\CommandesMagasin;
use App\Models\Prestation;
use App\Observers\CommandesMagasinObserver;
use App\Observers\PrestationObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Toujours charger les helpers (chap_money, chap_money_short) — fiable en prod même si
        // l’autoload Composer « files » n’est pas à jour ou si index.php diffère de ce dépôt.
        $helpers = app_path('helpers.php');
        if (is_file($helpers)) {
            require_once $helpers;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Prestation::observe(PrestationObserver::class);
        CommandesMagasin::observe(CommandesMagasinObserver::class);
    }
}
