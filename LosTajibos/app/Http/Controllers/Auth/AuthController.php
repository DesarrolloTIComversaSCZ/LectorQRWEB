<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Responses\TransactionResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Email\AuthEmailController;

class AuthController extends Controller
{
    public function sendRecoveryPassword(Request $request)
    {
        $this->validate($request, [
            "email" => "required|email|exists:users,email"
        ]);

        try {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $resetCode = rand(100000, 999999);
                $user->reset_code =
                    $user->reset_code = Hash::make($resetCode);
                $user->save();
                $class_authEmail = new AuthEmailController();
                $class_authEmail->RecoveryPasswordCode($request->email, $resetCode);
            }
            return redirect()->route('login')
                ->with('message_temp', 'Se ha enviado el código de recuperación de contraseña a tu correo');
        } catch (\Exception $e) {
            return abort(500);
        }
    }
}