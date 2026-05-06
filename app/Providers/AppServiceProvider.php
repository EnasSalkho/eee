<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use laravel\Passport\Passport;
use Carbon\CarbonInterval;
use Illuminate\Http\Request;
use App\Modules\Course\Services\CourseServices;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
      $this->app->singleton(CourseServices::class, function ($app){
        return new CourseServices();
      });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->rateLimiters();
        $this->mapModuleRoutes();
        Passport::enablePasswordGrant();
          Passport::tokensExpireIn(CarbonInterval::days(15));
        Passport::refreshTokensExpireIn(CarbonInterval::days(30));
        // Passport::personalAccessTokensExpireIn(CarbonInterval::days(30));
    }

    protected function mapModuleRoutes(): void
  {
    foreach (glob(base_path('app/Modules/*/route.php')) as $routeFile) {
      Route::prefix('api')
        ->middleware(['api', 'throttle:global'])
        ->group($routeFile);
    }
  }

  private function rateLimiters(): void
  {
    RateLimiter::for('global', function (Request $request) {
      $key = $request->user()?->id ? "user:{$request->user()->id}" : "ip:{$request->ip()}";
      return Limit::perMinute(100)->by($key);
    });
  }
}
