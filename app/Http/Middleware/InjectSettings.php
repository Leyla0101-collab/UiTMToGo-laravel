<?php

namespace App\Http\Middleware;

use App\Models\AppSetting;
use Closure;
use App\Models\Setting;

class InjectSettings
{
    public function handle($request, Closure $next)
    {
        $appSetting = AppSetting::first();
        $themeColor = $appSetting ? $appSetting->color : '#5F60B9';
        view()->share('themeColor', $themeColor);

        return $next($request);
    }
}
