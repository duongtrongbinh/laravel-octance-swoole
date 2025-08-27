<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetValidationLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLanguages = config('app.available_locales', ['en', 'ja']);

        $language = $request->get('lang');

        if (!$language) {
            $acceptLanguage = $request->header('Accept-Language');
            if ($acceptLanguage) {
                $language = explode(',', $acceptLanguage)[0];
                $language = explode('-', $language)[0];
            }
        }

        if (!$language) {
            $language = $request->header('X-Language');
        }

        if ($language && in_array($language, $supportedLanguages)) {
            App::setLocale($language);
        } else {
            App::setLocale(config('app.locale', 'en'));
        }

        return $next($request);
    }
}