<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;

class SetFrontendLocale
{
    /**
     * Resolve and apply the active frontend locale (th | en).
     * Priority: ?lang= query -> session('locale') -> cookie('dr_locale') -> default 'th'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('backend*') || $request->is('new-backend*')) {
            return $next($request);
        }

        $supported = dr_supported_locales();
        $locale = 'th';

        $queryLang = $request->query('lang');
        if (is_string($queryLang) && in_array($queryLang, $supported, true)) {
            $locale = $queryLang;
            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
            Cookie::queue('dr_locale', $locale, 60 * 24 * 365);
        } elseif ($request->hasSession() && in_array($request->session()->get('locale'), $supported, true)) {
            $locale = $request->session()->get('locale');
        } elseif (in_array($request->cookie('dr_locale'), $supported, true)) {
            $locale = $request->cookie('dr_locale');
            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        App::setLocale($locale);
        View::share('currentLocale', $locale);

        return $next($request);
    }
}
