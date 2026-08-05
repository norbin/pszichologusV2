<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\User;
use App\Service\ImageManagerService;
use App\Service\MenuService;
use App\Service\SeoService;
use App\Service\SitemapServices;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('AppServices', function ($app) {
            return new SitemapServices;
        });

        $this->app->singleton('ImageManager', function ($app) {
            return new ImageManagerService(new ImageManager(new Driver));
        });

        $this->app->singleton('MenuService', function ($app) {
            return new MenuService;
        });

        $this->app->singleton('SeoService', function ($app) {
            return new SeoService;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        Gate::before(function (User $user): ?bool {
            return $user->isAdmin() ? true : null;
        });

        View::composer('navigation-menu', function ($view): void {
            $view->with('navigationMenus', Menu::order()->get());
        });
    }
}
