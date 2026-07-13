<?php

namespace App\Http\DTO;

class ResetPasswordDTO
{
    public function __construct(
        private readonly string $email,
        private readonly string $otp,
        private readonly string $password,
    )
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getOtp(): string
    {
        return $this->otp;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
}
