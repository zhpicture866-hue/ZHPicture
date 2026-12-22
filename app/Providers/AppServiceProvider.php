<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use App\Helpers\ActiveRole;
use TakiElias\Tablar\Tablar;
use Illuminate\Support\Carbon;
// use Illuminate\Support\Facades\View;
// use App\View\Composers\NavbarComposer;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
        view()->composer('*', function ($view) {
        $tablar = app(Tablar::class);
        $view->with('tablar', $tablar);
    });

    Blade::if('activerole', function ($roleName) {
        return strtolower(ActiveRole::name()) === strtolower($roleName);
    });

    Blade::if('activeperm', function ($permission) {
        return ActiveRole::hasPermission($permission);
    });
        Carbon::setLocale('id');
        // View::composer('partials.navbar', NavbarComposer::class);
        RateLimiter::for('registrasi', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                // Maks 3 percobaan per menit per IP
                Limit::perMinute(3)->by('reg-ip-min:' . $request->ip()),
                // Maks 10 percobaan per jam per IP
                Limit::perHour(20)->by('reg-ip-hour:' . $request->ip()),
                // Maks 2 percobaan per hari untuk alamat email yang sama
                // (mencegah email bombing ke satu korban)
                Limit::perDay(5)->by('reg-email:' . sha1($email)),
            ];
        });
    }
}