<?php

namespace App\Http\DTO;

class ChangePasswordDTO
{
    public function __construct(
        private readonly string $oldPassword,
        private readonly string $newPassword,
    )
    {
    }

    public function getOldPassword(): string
    {
        return $this->oldPassword;
    }

    public function getNewPassword(): string
    {
        return $this->newPassword;
    }
}
