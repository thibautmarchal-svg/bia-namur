<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

/**
 * Approuve le reverse proxy place devant l'application (VM CBlue).
 *
 * La liste d'IP vient de config('app.trusted_proxies') (env TRUSTED_PROXIES).
 * Tant qu'elle est vide, aucun proxy n'est approuve : comportement sur.
 * On n'honore que X-Forwarded-For / Port / Proto, jamais Host ni Prefix
 * (le header au coeur de l'advisory Laravel de generation d'URL) ; le
 * domaine des URLs generees est de toute facon fige via APP_URL.
 *
 * NB : la lecture se fait ici, au runtime (service config disponible),
 * et non dans le closure de bootstrap/app.php qui s'execute trop tot
 * sous Laravel 12.
 */
class TrustProxies extends Middleware
{
    protected $headers = Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_PORT
        | Request::HEADER_X_FORWARDED_PROTO;

    public function __construct()
    {
        $proxies = config('app.trusted_proxies');

        $this->proxies = is_string($proxies) && $proxies !== ''
            ? explode(',', $proxies)
            : null;
    }
}
