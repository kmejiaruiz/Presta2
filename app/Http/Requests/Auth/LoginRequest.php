<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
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
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $user = User::query()->where('username', $this->username)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'message' => 'Este usuario no existe',
            ]);
        }

        if ($user->status != UserStatusEnum::ACTIVO->value) {
            throw ValidationException::withMessages([
                'message' => 'Usuario pendiente de aprobación',
            ]);
        }

        if (! Auth::attempt($this->only('username', 'password'), $this->boolean('remember'))) {

            throw ValidationException::withMessages([
                'message' => 'Contraseña incorrecta',
            ]);
        }
    }
}
