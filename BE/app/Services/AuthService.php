<?php

namespace App\Services;

use App\Http\DTO\ChangePasswordDTO;
use App\Http\DTO\LoginDTO;
use App\Http\DTO\ResetPasswordDTO;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\ResetPassword;
use App\Models\User;
use App\Repositories\AuthRepository;
use App\Http\DTO\RegisterDTO;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthService
{
    public function __construct(
        private readonly AuthRepository $authRepository
    ) {}

    public function register(RegisterDTO $registerDTO)
    {
        return $this->authRepository->register($registerDTO);
    }

    /**
     * @throws \Exception
     */
    public function login(LoginDTO $loginDTO)
    {
        $user = $this->authRepository->findByEmail($loginDTO->getEmail());

        if (!$user || !Hash::check($loginDTO->getPassword(), $user->password)) {
            throw new \Exception('Email hoặc mật khẩu không đúng');
        }

        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function logout($token)
    {
        if ($token) {
            $token->delete();
        }
    }

    /**
     * @throws \Exception
     */
    public function forgotPassword(string $email)
    {
        try {
            $user = $this->authRepository->findByEmail($email);
            if (!$user) {
                throw new \Exception('Email không tồn tại trong hệ thống');
            }

            $otp = rand(100000, 999999);

            Cache::put('reset_otp_' . $email, $otp, now()->addMinutes(5));

            Mail::to($email)->send(new ResetPassword($otp));
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * @throws \Exception
     */
    public function resetPassword(ResetPasswordDTO $resetPasswordDTO)
    {
        $cachedOtp = Cache::get('reset_otp_' . $resetPasswordDTO->getEmail());

        if (!$cachedOtp || $cachedOtp != $resetPasswordDTO->getOtp()) {
            throw new \Exception('Mã OTP không hợp lệ hoặc đã hết hạn');
        }

        $user = $this->authRepository->findByEmail($resetPasswordDTO->getEmail());
        $user->password = Hash::make($resetPasswordDTO->getPassword());
        $user->save();

        Cache::forget('reset_otp_' . $resetPasswordDTO->getEmail());
    }

    /**
     * @throws \Exception
     */
    public function changePassword(User $user, ChangePasswordDTO $changePasswordDTO)
    {
        if (!Hash::check($changePasswordDTO->getOldPassword(), $user->password)) {
            throw new \Exception('Mật khẩu cũ không chính xác');
        }

        $user->password = Hash::make($changePasswordDTO->getNewPassword());
        $user->save();
    }
}
