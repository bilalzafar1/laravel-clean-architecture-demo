<?php
namespace App\Infrastructure\Http\Controllers;

use App\Application\DTOs\UserDTO;
use App\Application\UseCases\CreateUserUseCase;
use App\Application\UseCases\GetUserUseCase;
use App\Infrastructure\Http\Requests\CreateUserRequest;
use Illuminate\Http\JsonResponse;

class UserController
{
    private CreateUserUseCase $createUserUseCase;
    private GetUserUseCase $getUserUseCase;

    public function __construct(CreateUserUseCase $createUserUseCase, GetUserUseCase $getUserUseCase)
    {
        $this->createUserUseCase = $createUserUseCase;
        $this->getUserUseCase = $getUserUseCase;
    }

    public function store(CreateUserRequest $request): JsonResponse
    {
        $userDTO = UserDTO::fromArray($request->validated());
        $user = $this->createUserUseCase->execute($userDTO);
        return response()->json([
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->getUserUseCase->execute($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json([
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
        ]);
    }
}
