<?php

namespace App\Http\Controllers\Email;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendRecoveryPasswordCodeEmail;

class AuthEmailController extends Controller
{
    public function RecoveryPasswordCode($email, $token)
    {
        try {
            $email = $email;
            $titulo = 'Los Tajibos';
            $mensaje = 'Hola, tu código de recuperación es: ' . $token;
            Mail::to($email)->send(new SendRecoveryPasswordCodeEmail($titulo, $mensaje));
            return true;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
