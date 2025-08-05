<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Models\Language;

class SetLocaleAndDirection
{
    public function handle($request, Closure $next)
    {
        $locale = $request->get('lang', session('lang', 'en'));
        App::setLocale($locale);
        session(['lang' => $locale]);

        $rtl = Language::where('code', $locale)->value('is_rtl') ?? false;
        app()->instance('current_direction', $rtl ? 'rtl' : 'ltr');
        return $next($request);
    }
}