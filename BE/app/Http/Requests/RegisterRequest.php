<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|integer|in:2,3',
            'status' => 'required|integer|in:1,2',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên là bắt buộc',
            'name.string' => 'Tên phải là một chuỗi',
            'email.required' => 'Email là bắt buộc',
            'email.string' => 'Email phải là một chuỗi',
            'email.email' => 'Email phải là một email hợp lệ',
            'email.unique' => 'Email đã tồn tại',
            'password.required' => 'Mật khẩu là bắt buộc',
            'password.string' => 'Mật khẩu phải là một chuỗi',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự',
            'password.confirmed' => 'Mật khẩu không khớp',
            'role.required' => 'Vai trò là bắt buộc',
            'role.integer' => 'Vai trò phải là một số nguyên',
            'role.in' => 'Vai trò phải là 2 hoặc 3',
            'status.required' => 'Trạng thái là bắt buộc',
            'status.integer' => 'Trạng thái phải là một số nguyên',
            'status.in' => 'Trạng thái phải là 1 hoặc 2',
        ];
    }
}
