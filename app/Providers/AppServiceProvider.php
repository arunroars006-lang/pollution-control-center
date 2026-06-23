<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\Center\Repositories\CenterRepository;
use App\Modules\Center\Repositories\CenterRepositoryInterface;
use App\Modules\Role\Repositories\RoleRepository;
use App\Modules\Role\Repositories\RoleRepositoryInterface;
use App\Modules\User\Policies\UserPolicy;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(CenterRepositoryInterface::class, CenterRepository::class);
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
    }
}
