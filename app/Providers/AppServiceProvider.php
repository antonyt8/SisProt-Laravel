<?php

namespace App\Providers;

use App\Models\Processo;
use App\Policies\ProcessoPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(Processo::class, ProcessoPolicy::class);

        Gate::define('admin-access', static fn ($user): bool => $user->ativo && $user->isAdmin());
        Gate::define('protocolo-access', static fn ($user): bool => $user->ativo && $user->isProtocolo());
        Gate::define('setor-access', static fn ($user): bool => $user->ativo && $user->isSetor());
        Gate::define('consulta-access', static fn ($user): bool => $user->ativo);
    }
}
