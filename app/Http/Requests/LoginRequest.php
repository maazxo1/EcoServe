<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;  // Always return true since it's a public form
    }

    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'Please provide a valid email address.',
            'email.email' => 'Please provide a valid email format.',  // Added this
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.', // Added this
        ];
    }
}
