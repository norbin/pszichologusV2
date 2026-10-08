<?php

namespace App\Providers;

use App\Http\Responses\AccountRegistrationResponse;
use App\Models\Menu;
use App\Models\User;
use App\Service\ImageManagerService;
use App\Service\MenuService;
use App\Service\SeoService;
use Carbon\Carbon;
use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use Filament\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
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
        $this->app->bind(RegistrationResponse::class, AccountRegistrationResponse::class);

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

        VerifyEmail::toMailUsing(function (mixed $notifiable, string $verificationUrl): MailMessage {
            return (new MailMessage)
                ->subject(__('Verify Email Address'))
                ->line(__('Please click the button below to verify your email address.'))
                ->action(__('Verify Email Address'), $verificationUrl)
                ->line(__('If you did not create an account, no further action is required.'))
                ->salutation(new HtmlString(implode('<br>', [
                    __('Magyar-Gáti Szilvia'),
                    __('Counselling psychologist'),
                    __('0670 617 9465'),
                    __('szilvia.gati@gmail.com'),
                    __('http://pszichologus-gatiszilvia.hu'),
                ])));
        });

        Gate::before(function (User $user): ?bool {
            return $user->isAdmin() ? true : null;
        });

        View::composer('navigation-menu', function ($view): void {
            $view->with('navigationMenus', Menu::order()->get());
        });
    }
}
