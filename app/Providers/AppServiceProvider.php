<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Trilhas;
use App\Models\Conteudos;
use App\Policies\TrilhasPolicy;
use App\Policies\ConteudosPolicy;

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
      Gate::policy(Trilhas::class, TrilhasPolicy::class);
      Gate::policy(Conteudos::class, ConteudosPolicy::class);
    }
}
