<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('seller', fn (User $user) => $user->isSeller());
        Gate::define('customer', fn (User $user) => ! $user->isSeller());
    }
}
