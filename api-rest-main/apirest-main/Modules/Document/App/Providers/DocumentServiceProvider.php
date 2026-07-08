<?php

namespace Modules\Document\App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class DocumentServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Document';

    protected string $moduleNameLower = 'document';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        // $this->registerCommands();
        // $this->registerCommandSchedules();
        // $this->registerTranslations();
        $this->registerConfig();
        //     $this->registerViews();
        //     $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/migrations'));
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([module_path($this->moduleName, 'config/config.php') => config_path($this->moduleNameLower . '.php')], 'config');
        $this->mergeConfigFrom(module_path($this->moduleName, 'config/config.php'), $this->moduleNameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

}
