<?php

namespace App\Repositories;

use App\Http\DTO\RegisterDTO;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthRepository
{
    public function register(RegisterDTO $registerDTO)
    {
        return User::create([
            'name' => $registerDTO->getName(),
            'email' => $registerDTO->getEmail(),
            'password' => Hash::make($registerDTO->getPassword()),
            'role' => $registerDTO->getRole(),
            'status' => $registerDTO->getStatus(),
        ]);
    }

    public function findByEmail(string $email)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new \Exception('User không tồn tại trong hệ thống');
        }

        return $user;
    }

    public function checkByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }
}
