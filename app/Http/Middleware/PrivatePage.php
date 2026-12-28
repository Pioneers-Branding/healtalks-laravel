<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Pages with personal data: not cached, not indexed, not framed, and the address isn't passed to other sites. */
class PrivatePage
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $response->headers->add([
            'Cache-Control' => 'no-store, private',
            'X-Robots-Tag' => 'noindex',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'same-origin',
        ]);

        return $response;
    }
}
