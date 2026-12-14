<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $email = $this->input('correo_institucional');
        if (is_string($email)) {
            $this->merge(['correo_institucional' => strtolower(trim($email))]);
        }
    }

    /**
     * Permite que la solicitud de registro llegue a la validación.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define los requisitos para los datos enviados al crear una cuenta.
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo_institucional' => [
                'required',
                'email',
                'unique:users,correo_institucional',
                'regex:/^[a-zA-Z0-9._%+-]+@uas\.edu\.mx$/i',
            ],
            'password' => ['required', 'string', Password::min(12)->mixedCase()->numbers()->symbols()],
            'carrera' => ['required', 'string', 'exists:carreras,nombre'],
        ];
    }

    /**
     * Mensajes de validación mostrados al usuario.
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser texto.',
            'apellido.max' => 'El apellido no puede tener más de 100 caracteres.',
            'correo_institucional.required' => 'El correo institucional es obligatorio.',
            'correo_institucional.email' => 'El correo institucional no tiene un formato válido.',
            'correo_institucional.unique' => 'El correo institucional ya está registrado.',
            'correo_institucional.regex' => 'El correo institucional debe pertenecer al dominio @uas.edu.mx.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser texto.',
            'password' => 'La contraseña debe tener al menos 12 caracteres, incluyendo mayúsculas, minúsculas, números y símbolos.',
            'carrera.required' => 'Debes seleccionar una carrera.',
            'carrera.string' => 'La carrera seleccionada no es válida.',
            'carrera.exists' => 'La carrera seleccionada no está disponible.',
        ];
    }
}