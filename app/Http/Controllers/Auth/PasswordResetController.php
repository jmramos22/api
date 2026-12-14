<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function sendLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9._%+-]+@uas\.edu\.mx$/i'],
        ]);

        Password::sendResetLink([
            'correo_institucional' => strtolower(trim((string) $request->input('email'))),
        ]);

        return response()->json([
            'message' => 'Si el correo está registrado, recibirás instrucciones para restablecer la contraseña.',
        ], 202);
    }

    public function reset(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9._%+-]+@uas\.edu\.mx$/i'],
            'password' => ['required', 'confirmed', 'string', PasswordRule::min(12)->mixedCase()->numbers()->symbols()],
        ]);

        $status = Password::reset(
            [
                'correo_institucional' => strtolower(trim($validated['email'])),
                'token' => $validated['token'],
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
                $user->tokens()->delete();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'El enlace para restablecer la contraseña no es válido o ya venció.',
            ], 422);
        }

        return response()->json([
            'message' => 'La contraseña se actualizó. Ya puedes iniciar sesión.',
        ]);
    }
}
