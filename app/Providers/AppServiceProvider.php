<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Trilhas;
use App\Models\Conteudos;
use App\Models\User;
use App\Policies\TrilhasPolicy;
use App\Policies\ConteudosPolicy;
use App\Policies\UserPolicy;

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
      Gate::policy(User::class, UserPolicy::class);
    }
}
