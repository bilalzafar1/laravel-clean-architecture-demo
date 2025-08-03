<?php
namespace App\Infrastructure\Persistence;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User as EloquentUser;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function create(User $user): User
    {
        $eloquentUser = new EloquentUser();
        $eloquentUser->name = $user->getName();
        $eloquentUser->email = $user->getEmail();
        $eloquentUser->password = bcrypt('password'); // Default password
        $eloquentUser->save();

        $user->setId($eloquentUser->id);
        return $user;
    }

    public function findById(int $id): ?User
    {
        $eloquentUser = EloquentUser::find($id);
        if (!$eloquentUser) {
            return null;
        }

        $user = new User($eloquentUser->name, $eloquentUser->email);
        $user->setId($eloquentUser->id);
        return $user;
    }
}
