<?php

namespace Fill84\LaravelFirewall;

use Illuminate\Support\ServiceProvider;
use Fill84\LaravelFirewall\Http\Middleware\Firewall;

class FirewallServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/firewall.php',
            'firewall'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__ . '/../config/firewall.php' => config_path('firewall.php'),
        ], 'firewall-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'firewall-migrations');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/laravel-firewall'),
        ], 'firewall-views');

        // Publish routes (optional)
        $this->publishes([
            __DIR__ . '/../routes/web.php' => base_path('routes/firewall-admin.php'),
        ], 'firewall-routes');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'firewall');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Load routes if they exist
        if (file_exists(base_path('routes/firewall-admin.php'))) {
            $this->loadRoutesFrom(base_path('routes/firewall-admin.php'));
        }

        // Register middleware
        $router = $this->app['router'];
        $router->aliasMiddleware('firewall', Firewall::class);
    }
}
