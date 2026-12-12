<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Cualquiera puede registrarse: no requiere permisos.
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:60',
            // El correo debe ser único en la tabla users.
            'email'    => 'required|email|max:120|unique:users,email',
            // confirmed exige que exista password_confirmation y coincida.
            'password' => 'required|string|min:8|confirmed',
            'bio'      => 'nullable|string|max:200',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Dinos tu nombre.',
            'email.required'     => 'El correo es obligatorio.',
            'email.email'        => 'Escribe un correo válido.',
            'email.unique'       => 'Ese correo ya está registrado.',
            'password.required'  => 'Debes elegir una contraseña.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'   => 'nombre',
            'email'  => 'correo electrónico',
            'bio'    => 'biografía',
            'avatar' => 'foto de perfil',
        ];
    }
}
