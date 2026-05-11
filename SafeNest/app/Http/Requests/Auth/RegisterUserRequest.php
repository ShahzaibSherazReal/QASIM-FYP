<?php

namespace App\Http\Requests\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'captcha_answer' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $expected = (string) session('captcha.auth.register');
                    if ($expected === '' || trim((string) $value) !== $expected) {
                        $fail(__('Invalid CAPTCHA answer.'));
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Your full name is required.'),
            'email.required' => __('Email is required for registration.'),
            'email.email' => __('Please provide a valid email address.'),
            'email.unique' => __('This email is already registered.'),
            'password.required' => __('Please create a password.'),
            'password.confirmed' => __('Password confirmation does not match.'),
            'captcha_answer.required' => __('Please solve the CAPTCHA challenge.'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(strip_tags((string) $this->input('name'))),
            'email' => strtolower(trim(strip_tags((string) $this->input('email')))),
            'captcha_answer' => trim(strip_tags((string) $this->input('captcha_answer'))),
        ]);
    }
}
