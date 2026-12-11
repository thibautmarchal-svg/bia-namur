<?php

namespace App\Providers;

use App\Models\Brief;
use App\Observers\BriefObserver;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Securite : fige la racine de toutes les URLs generees sur APP_URL.
        // Empeche le host poisoning (Host / X-Forwarded-Host falsifie) qui
        // pourrait detourner un magic link, un mail ou un webhook vers un
        // domaine attaquant. Applique uniquement quand APP_URL est en https
        // (prod/staging), pour ne pas casser le dev local en http.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
            URL::forceRootUrl(config('app.url'));
        }

        // Pas de wrapping {data: ...} sur les Resources : on utilise Inertia,
        // et l'eveloppe est genante cote Vue. On expose le payload plat.
        JsonResource::withoutWrapping();

        // Push notifications : declenche le job quand un brief passe a publie.
        Brief::observe(BriefObserver::class);
    }
}
