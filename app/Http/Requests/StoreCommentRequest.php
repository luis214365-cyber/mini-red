<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            // El comentario: obligatorio y corto.
            'body'    => 'required|string|max:300',
            // El post al que pertenece DEBE existir en la tabla posts.
            'post_id' => 'required|exists:posts,id',
        ];
    }

    public function messages(): array
    {
        return [
            'body.required'  => 'El comentario no puede estar vacío.',
            'body.max'       => 'El comentario es demasiado largo (máx. 300).',
            'post_id.exists' => 'La publicación ya no existe.',
        ];
    }

    public function attributes(): array
    {
        return [
            'body' => 'comentario',
        ];
    }
}
