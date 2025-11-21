<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $loader = AliasLoader::getInstance();
        $loader->alias('LogNote', \App\Helpers\LogActivity::class);
        $loader->alias('decrypted', \App\Helpers\EncryptionTrait::class);
        $loader->alias('convertText', \App\Helpers\AngkaKeTeksTrait::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->username.$request->ip());
        });

        // Carbon::setLocale('id');
        \Carbon\Carbon::setLocale('id');
    }
}
