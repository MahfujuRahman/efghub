<?php

namespace App\Providers;

use App\Models\Admin;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // The Super Administrator passes every permission check (social-cart-app pattern).
        Gate::before(fn (mixed $user): ?bool => $user instanceof Admin && $user->isSuperAdmin() ? true : null);

        $this->configureRateLimiters();
    }

    private function configureRateLimiters(): void
    {
        // Customer API: keyed by user when signed in, by IP otherwise.
        RateLimiter::for('api', fn (Request $request): Limit => Limit::perMinute(60)->by(
            $request->user()?->getAuthIdentifier() ?: $request->ip(),
        ));

        // Sign-up, login and forgot password: 10 requests a minute per IP. Wrong passwords
        // also lock the account + IP pair (Api\V1\Auth\AuthService) and each code allows 5 tries.
        RateLimiter::for('auth', fn (Request $request): Limit => Limit::perMinute(10)->by('auth:'.$request->ip()));

        // KYC uploads: 30 files a minute per customer.
        RateLimiter::for('uploads', fn (Request $request): Limit => Limit::perMinute(30)->by('uploads:'.($request->user()?->getAuthIdentifier() ?: $request->ip())));

        // Website contact form: 5 messages a minute per IP.
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinute(5)->by('contact:'.$request->ip()));
    }
}
