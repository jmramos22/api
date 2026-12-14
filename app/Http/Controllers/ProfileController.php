<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        $rules = [
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'apellido' => ['sometimes', 'required', 'string', 'max:100'],
        ];

        if ($user->rol === 'ESTUDIANTE') {
            $rules['carrera'] = [
                'sometimes',
                'required',
                'string',
                Rule::exists('carreras', 'nombre')->where('activa', true),
            ];
        } elseif ($request->has('carrera')) {
            throw ValidationException::withMessages([
                'carrera' => 'Solo los estudiantes pueden cambiar la carrera desde su perfil.',
            ]);
        }

        $validated = $request->validate($rules);
        $user->update($validated);

        return response()->json([
            'message' => 'Tu perfil se actualizó correctamente.',
            'user' => $user->fresh(),
        ]);
    }
}
