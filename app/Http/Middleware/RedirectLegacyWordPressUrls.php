<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * ?p=XXXXX URLs are leftovers from the 2026 SEO-spam backdoor (thousands of
 * them in GSC). A 301 to home merged that spam cluster into the homepage, so
 * Google picked a spam domain as home's canonical. 410 Gone tells Google to
 * drop them outright.
 *
 * ponytail: blanket 410, no per-id mapping. If a real ?p= id ever matters,
 * add a specific redirect above this catch-all.
 */
class RedirectLegacyWordPressUrls
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->query('p') !== null) {
            abort(410);
        }

        return $next($request);
    }
}
