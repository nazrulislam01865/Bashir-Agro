<?php

namespace App\Providers;

use App\Modules\Website\Models\SiteSetting;
use App\Support\HandlesImages;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $settings = [];

        try {
            if (Schema::hasTable('site_settings')) {
                $settings = SiteSetting::values();
            }
        } catch (Throwable) {
            $settings = [];
        }

        $brandName = $settings['brand_name'] ?? config('app.name', 'Bashir Agro');
        $logoPath = $settings['logo_path'] ?? 'public:images/default/bashir-agro-logo.svg';
        $faviconPath = $settings['favicon_path'] ?? null;

        View::share('sharedBrandName', $brandName);
        View::share('sharedLogoUrl', HandlesImages::url($logoPath));
        View::share('sharedLogoAlt', $settings['logo_alt'] ?? ($brandName.' logo'));

        // A dedicated favicon takes priority. Until one is uploaded, the current
        // website logo is used, so changing the logo also updates browser branding.
        View::share('sharedFaviconUrl', HandlesImages::url($faviconPath ?: $logoPath));
    }
}
