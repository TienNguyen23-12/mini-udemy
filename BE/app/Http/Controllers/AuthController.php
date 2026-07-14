<?php

namespace App\Http\Controllers;

use App\Http\DTO\ChangePasswordDTO;
use App\Http\DTO\LoginDTO;
use App\Http\DTO\RegisterDTO;
use App\Http\DTO\ResetPasswordDTO;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function __construct(
        public readonly AuthService $authService,
    ) {}

    public function register(RegisterRequest $registerRequest)
    {
        try {
            $registerDTO = new RegisterDTO(
                name: $registerRequest->input('name'),
                email: $registerRequest->input('email'),
                password: $registerRequest->input('password'),
                role: $registerRequest->input('role') ?? 3,
                status: $registerRequest->input('status') ?? 1,
            );

            $this->authService->register($registerDTO);

            return response()->json([
                'message' => 'Mã OTP đã được gửi đến email của bạn',
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 400, [], JSON_UNESCAPED_UNICODE);
        }
    }

    public function verifyRegister(Request $request)
    {
        $email = $request->input('email');
        $otp = $request->input('otp');

        try {
            $user = $this->authService->verifyRegister($email, $otp);

            return response()->json([
                'message' => 'Đăng ký tài khoản thành công',
                'data' => $user,
            ], 201, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 400, [], JSON_UNESCAPED_UNICODE);
        }
    }

    public function login(LoginRequest $loginRequest)
    {
        try {
            $loginDTO = new LoginDTO(
                email: $loginRequest->input('email'),
                password: $loginRequest->input('password'),
            );

            $data = $this->authService->login($loginDTO);

            return response()->json([
                'message' => 'Đăng nhập thành công',
                'access_token' => $data['access_token'],
                'user' => $data['user'],
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }
    }

    public function logout(Request $request)
    {
        $currentToken = $request->user()->currentAccessToken();

        $this->authService->logout($currentToken);

        return response()->json([
            'status'  => 200,
            'message' => 'Đã đăng xuất thành công.'
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function forgotPassword(Request $request)
    {
        $email = $request->input('email');

        try {
            $this->authService->forgotPassword($email);

            return response()->json([
                'messages' => 'Lấy lại mật khẩu thành công',
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $exception) {
            return response()->json([
                'messages' => $exception->getMessage(),
            ]);
        }
    }

    public function resetPassword(ResetPasswordRequest $resetPasswordRequest)
    {
        try {
            $resetPasswordDTO = new ResetPasswordDTO(
                email: $resetPasswordRequest->input('email'),
                otp: $resetPasswordRequest->input('otp'),
                password: $resetPasswordRequest->input('password'),
            );

            $this->authService->resetPassword($resetPasswordDTO);

            return response()->json([
                'message' => 'Mật khẩu của bạn đã được thay đổi thành công.',
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 400, [], JSON_UNESCAPED_UNICODE);
        }
    }

    public function changePassword(ChangePasswordRequest $changePasswordRequest)
    {
        try {
            $user = $changePasswordRequest->user();

            $changePasswordDTO = new ChangePasswordDTO(
                oldPassword: $changePasswordRequest->input('old_password'),
                newPassword: $changePasswordRequest->input('password'),
            );

            $this->authService->changePassword($user, $changePasswordDTO);
            return response()->json([
                'message' => 'Đổi mật khẩu thành công.',
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 400, [], JSON_UNESCAPED_UNICODE);
        }
    }
}
