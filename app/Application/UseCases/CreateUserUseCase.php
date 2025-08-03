<?php
namespace App\Application\UseCases;

use App\Application\DTOs\UserDTO;
use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepositoryInterface;

class CreateUserUseCase
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(UserDTO $userDTO): User
    {
        $user = new User($userDTO->name, $userDTO->email);
        return $this->userRepository->create($user);
    }
}
