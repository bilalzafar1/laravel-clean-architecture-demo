<?php

namespace App\Providers;

use App\Application\UseCases\CreateUserUseCase;
use App\Application\UseCases\GetUserUseCase;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Infrastructure\Persistence\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(CreateUserUseCase::class, function ($app) {
            return new CreateUserUseCase($app->make(UserRepositoryInterface::class));
        });
        $this->app->bind(GetUserUseCase::class, function ($app) {
            return new GetUserUseCase($app->make(UserRepositoryInterface::class));
        });
    }
}
