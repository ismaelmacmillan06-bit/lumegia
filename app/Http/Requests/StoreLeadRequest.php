<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'telefono' => ['required', 'digits:10'],
            'correo' => ['required', 'email', 'max:150'],
            'tramite' => ['required', Rule::in(config('tramites.opciones'))],
            'mensaje' => ['nullable', 'string', 'max:1000'],
            // Honeypot: campo invisible que solo un bot llenaría.
            'sitio_web' => ['prohibited'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe tu nombre completo.',
            'nombre.max' => 'El nombre no puede tener más de 150 caracteres.',
            'telefono.required' => 'Escribe tu número de teléfono.',
            'telefono.digits' => 'El teléfono debe tener exactamente 10 dígitos.',
            'correo.required' => 'Escribe tu correo electrónico.',
            'correo.email' => 'Escribe un correo electrónico válido.',
            'correo.max' => 'El correo no puede tener más de 150 caracteres.',
            'tramite.required' => 'Selecciona el trámite de tu interés.',
            'tramite.in' => 'Selecciona una opción válida de la lista.',
            'mensaje.max' => 'El mensaje no puede tener más de 1000 caracteres.',
        ];
    }
}
