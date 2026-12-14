<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, int $id, string $hash)
    {
        abort_unless(URL::hasValidSignature($request), 403, 'El enlace de verificación no es válido o ya venció.');

        $user = User::query()->findOrFail($id);
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return redirect(rtrim((string) config('services.web.base_url'), '/').'/email/verified');
    }

    public function resend(Request $request)
    {
        $user = $request->user();
        abort_if($user->hasVerifiedEmail(), 409, 'El correo institucional ya está verificado.');

        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Enviamos un nuevo enlace de verificación a tu correo institucional.',
        ], 202);
    }
}
