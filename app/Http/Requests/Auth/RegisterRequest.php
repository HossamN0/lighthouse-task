<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'gender' => 'required|string|in:male,female',
            'phone' => ['required', 'regex:/^\+[1-9]\d{1,14}$/', 'max:20',],
            'birth_date' => 'required|date|before:today',
            'country' => 'required|string|max:50',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }
}
