<?php

namespace Vittozich\Modulara\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Vittozich\Modulara\Modular;

class ModularaRouteServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        /** @var $modular Modular */
        $modular = app(Modular::class);

        $this->routes(function () use ($modular) {
            foreach ($modular->getOnlyRoutesPath() as $moduleRoutePath) {
                $this->registerModuleRoutes($moduleRoutePath);
            }
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }

    protected function registerModuleRoutes(string $moduleRoutePath): void
    {
        $routeFiles = $this->getModuleRouteFiles($moduleRoutePath);

        if (!empty($routeFiles['api'])) {
            Route::prefix('api')
                ->middleware('api')
                ->group($routeFiles['api']);
        }

        if (!empty($routeFiles['web'])) {
            Route::middleware('web')
                ->group($routeFiles['web']);
        }
    }

    protected function getModuleRouteFiles(string $moduleRoutePath): array
    {
        $routeFiles = [];

        $apiFile = $moduleRoutePath . DIRECTORY_SEPARATOR . 'api.php';
        if (is_file($apiFile)) {
            $routeFiles['api'] = $apiFile;
        }

        $webFile = $moduleRoutePath . DIRECTORY_SEPARATOR . 'web.php';
        if (is_file($webFile)) {
            $routeFiles['web'] = $webFile;
        }

        return $routeFiles;
    }
}
