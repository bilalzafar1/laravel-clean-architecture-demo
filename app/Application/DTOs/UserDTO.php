<?php

namespace App\Application\DTOs;

class UserDTO
{
    public string $name;
    public string $email;

    public function __construct(string $name, string $email)
    {
        $this->name = $name;
        $this->email = $email;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['email']
        );
    }
}
