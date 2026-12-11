<?php

namespace App\Providers;

use App\Contracts\AiSpeakingAssessor;
use App\Contracts\NotificationChannel;
use App\Enums\RoleName;
use App\Models\User;
use App\Services\Notifications\HttpWhatsAppChannel;
use App\Services\Notifications\LogWhatsAppChannel;
use App\Services\NullAiSpeakingAssessor;
use App\Support\FeatureFlag;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(NotificationChannel::class, function () {
            return config('library.whatsapp_driver', 'log') === 'http'
                ? new HttpWhatsAppChannel
                : new LogWhatsAppChannel;
        });

        $this->app->bind(AiSpeakingAssessor::class, NullAiSpeakingAssessor::class);
    }

    public function boot(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        Model::preventLazyLoading(! app()->isProduction());
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        Blade::if('feature', fn (string $feature): bool => FeatureFlag::enabled($feature));

        Gate::define('view-leaderboard', function (User $user): bool {
            if ($user->hasRole(RoleName::Siswa->value)) {
                return $user->student?->loadMissing('level')?->level?->code !== 'SD';
            }

            return $user->hasAnyRole([RoleName::Admin->value, RoleName::Tutor->value]);
        });

        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::transliterate($request->string('email')->lower()->toString().'|'.$request->ip());

            return Limit::perMinute(5)->by($key);
        });

        RateLimiter::for('public-catalog', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('guestbook', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
