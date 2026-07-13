<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'email' => 'required|email',
            'otp' => 'required|string',
            'password' => 'required|string|min:8'
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email là trường bắt buộc',
            'email.email' => 'Email phải đúng định dạng email',
            'otp.required' => 'OTP là trường bắt buộc',
            'otp.string' => 'OTP phải là chuỗi',
            'password.required' => 'Password là trường bắt buộc',
            'password.string' => 'Password phải là chuỗi',
            'password.min' => 'Password ít nhất 8 ký tự',
        ];
    }
}
