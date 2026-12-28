<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $identity = trim((string) $this->string('identity'));
        $password = (string) $this->input('password');

        $user = User::query()
            ->where('email', $identity)
            ->orWhere('name', $identity)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            event(new Failed('web', $user, ['email' => $identity, 'password' => $password]));

            throw ValidationException::withMessages([
                'identity' => trans('auth.failed'),
            ]);
        }

        Auth::login($user);
        $this->session()->regenerate();
    }
}
