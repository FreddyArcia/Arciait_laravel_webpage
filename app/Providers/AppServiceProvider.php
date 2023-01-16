<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerManagers('App\Managers\Contracts\I[Manager]Manager'
            , 'App\Managers\Implementations\[Manager]Manager'
            , [
                'EmailSubjects',
            ]);
    }

    /**
     * Inject all managers listed
     * @param $servicePath
     * @param $implementationPath
     * @param $managers
     * @return void
     */
    private function registerManagers($servicePath, $implementationPath, $managers): void
    {
        foreach($managers as $manager) {
            $imp = str_replace('[Manager]', $manager, $implementationPath);
            $serv = str_replace('[Manager]', $manager, $servicePath);

            $this->app->bind(
                $serv,
                $imp
            );
        }
    }
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
