<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Debe estar logueado para publicar.
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            // Cuerpo del post: obligatorio, texto, hasta 500 caracteres.
            'body' => 'required|string|max:500',
            // Imagen opcional, formato imagen, máx 2 MB.
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'No puedes publicar algo vacío.',
            'body.max'      => 'La publicación no puede superar los 500 caracteres.',
            'image.image'   => 'El archivo debe ser una imagen.',
            'image.mimes'   => 'Solo se permiten imágenes JPG o PNG.',
            'image.max'     => 'La imagen no puede pesar más de 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'body' => 'contenido',
            'image' => 'imagen',
        ];
    }
}
