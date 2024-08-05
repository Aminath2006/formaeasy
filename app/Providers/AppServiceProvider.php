<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use App\Observers\InOrUpObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Services\ApplicationSettingsService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ApplicationSettingsService::class, function ($app) {
            return new ApplicationSettingsService();
        });
    }

    protected function getModels()
    {
        $models = [];
        $modelPath = app_path('Models');

        // Scan all files in the Models directory
        foreach (File::files($modelPath) as $file) {
            $className = 'App\\Models\\' . $file->getFilenameWithoutExtension();

            if (class_exists($className) && is_subclass_of($className, Model::class)) {
                $models[] = $className;
            }
        }

        return $models;
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $models = $this->getModels();

        foreach ($models as $model) {
            if ($model !== 'App\\Models\\User' && $model !== 'App\\Models\\PersonnelInfo') {
                $model::observe(InOrUpObserver::class);
            }
        }
        
        Carbon::setLocale('fr');
        Paginator::useBootstrapFive();
    }
}
