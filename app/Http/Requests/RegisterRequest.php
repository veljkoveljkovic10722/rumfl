<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "first_name" => ['bail', 'required', 'min:3', 'regex:/^[A-ZŠĐČĆŽ]/u'],
            "last_name" => ['bail', 'required', 'min:3', 'regex:/^[A-ZŠĐČĆŽ]/u'],
            "email" => "bail|required|email",
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            "city" => "bail|required|min:3",
            "address" => "bail|required|min:3",
            'phone' => 'required|numeric|digits_between:8,15'
        ];
    }
}
