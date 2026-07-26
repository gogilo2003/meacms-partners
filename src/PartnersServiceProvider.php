<?php

namespace MeaCms\Partners;

use MeaCms\Menu\MenuItem;
use MeaCms\Menu\MenuRegistry;
use Illuminate\Support\ServiceProvider;

class PartnersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/Routes/partners.php');

        if ($this->app->runningInConsole()) {
            // Dashboard resources tag
            $this->publishes([
                __DIR__.'/../resources/js/Pages/Dashboard' => resource_path('js/Pages/Dashboard'),
            ], 'meacms-partners-dashboard');

            // Website resources tag
            $this->publishes([
                __DIR__.'/../resources/js/Components/Web' => resource_path('js/Components/Web'),
            ], 'meacms-partners-web');

            // Group tag
            $this->publishes([
                __DIR__.'/../resources/js' => resource_path('js/vendor/meacms/partners'),
            ], 'meacms-partners');
        }

        $this->registerMenu();
    }

    protected function registerMenu(): void
    {
        if (! $this->app->bound(MenuRegistry::class)) {
            return;
        }

        $registry = $this->app->make(MenuRegistry::class);

        // Register Partners admin menu item
        $registry->register('admin', new MenuItem(
            name: 'dashboard-partners',
            caption: 'Partners',
            icon: 'partners',
            route: 'dashboard-partners',
            order: 80,
        ));
    }
}
