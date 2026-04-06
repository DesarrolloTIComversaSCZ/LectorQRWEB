<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\Create as UserCreate;
use App\Models\User;
use App\Services\Invoices\ProviderInvoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function Index()
    {
        session(['view' => 'user.index']);
        $users = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.id', 'users.name', 'users.email', 'roles.name as role_name', 'users.status')
            ->get();
        return view('users.index', compact('users'));
    }
    public function Create()
    {
        session(['view' => 'user.create']);
        return view('users.create');
    }
    public function Store(UserCreate $request)
    {
        $this->validate($request, ['email' => "unique:users,email"]);
        try {
            $reset_code = random_int(100000, 999999);
            $hash_reset_code = Hash::make($reset_code);
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt("5!3e8f1-.!9d7a0e4.!-2.-d1e3-5.7c"),
                'role_id' => $request->role_id,
                'reset_code' => $hash_reset_code,
                'created_by' => Auth::user()->id,
            ]);
            return redirect()
                ->route('user.index')
                ->with('response', json_encode(["code" => "SUCCESS", "message" => "Usuario creado exitosamente. Use el siguiente código como contraseña inicial. (" . $reset_code . ")"]));
        } catch (\Exception $e) {
            return redirect()
                ->route('user.index')
                ->with('response', json_encode(["code" => "ERROR", "message" => 'Ocurrió un error al crear el usuario: ' . $e->getMessage()]));
        }
    }
    public function Disable(Request $request)
    {
        $user = User::find($request->id);

        if (!$user) {
            return response()->json(["code" => "WARNING", "message" => "El usuario que intenta desactivar no existe"]);
        }

        if ($user->status == 0) {
            return response()->json(["code" => "WARNING", "message" => "El usuario ya está desactivado"]);
        }

        // No permitir que un usuario se desactive a sí mismo
        if ($request->id == auth()->id()) {
            return response()->json(["code" => "WARNING", "message" => "No puede desactivar su propia cuenta"]);
        }

        try {
            $user->status = 0;
            $user->save();
            return response()->json(["code" => "SUCCESS", "message" => "Usuario desactivado satisfactoriamente"]);
        } catch (\Exception $e) {
            return response()->json(["code" => "ERROR", "message" => "Hubo un problema al desactivar el usuario. " . $e->getMessage()]);
        }
    }
    public function Enable(Request $request)
    {
        $user = User::find($request->id);

        if (!$user) {
            return response()->json(["code" => "WARNING", "message" => "El usuario que intenta activar no existe"]);
        }

        if ($user->status == 1) {
            return response()->json(["code" => "WARNING", "message" => "El usuario ya está activo"]);
        }

        if ($request->id == auth()->id()) {
            return response()->json(["code" => "WARNING", "message" => "No puede activar su propia cuenta"]);
        }

        try {
            $user->status = 1;
            $user->login_attempts = 0;
            $user->save();

            return response()->json(["code" => "SUCCESS", "message" => "Usuario activado satisfactoriamente"]);
        } catch (\Exception $e) {
            return response()->json(["code" => "ERROR", "message" => "Hubo un problema al activar el usuario. " . $e->getMessage()]);
        }
    }
}
