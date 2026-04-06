<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request)
    {
        if (!session()->has('reset_email')) {
            abort(404);
        }
        $email = session()->get('reset_email');
        $user = \App\Models\User::where('email', $email)->first();
        if (!$user) {
            abort(404);
        }
        $request->validate([
            'password' => 'required|min:8',
            'repeat_password' => 'required|same:password'
        ]);
        $user->password = Hash::make($request->password);
        $user->save();
        session()->forget('reset_email');
        return redirect()->route('login');
    }

    public function Request_Reset(Request $request)
    {
        try {
            $user = User::find($request->id);

            if (!$user) {
                return response()->json(["code" => "WARNING", "message" => "El usuario que intenta desactivar no existe"]);
            }
            $reset_code = random_int(100000, 999999);
            $user->reset_code = Hash::make($reset_code);
            $user->save();

            return json_encode(["code" => "SUCCESS", "message" => "Contraseña restablecida exitosamente. Use el siguiente código como contraseña inicial. (" . $reset_code . ")"]);
        } catch (\Exception $e) {
            return  json_encode(["code" => "ERROR", "message" => 'Ocurrió un error al crear el usuario: ' . $e->getMessage()]);
        }
    }
    public function edit($id, $token)
    {
        $user = User::find($id);
        $token = str_replace('c9m45dj9j54dh6g7ky4q2wdy211gu8g', '', base64_decode($token));
        if ($user != null && $user->reset_code != "" &&  Hash::check($token, $user->reset_code)) {
            $user->reset_code = "";
            $user->save();
            session()->put('reset_email', $user->email);
            return view('auth.reset-password');
        }
        abort(404);
    }
}
