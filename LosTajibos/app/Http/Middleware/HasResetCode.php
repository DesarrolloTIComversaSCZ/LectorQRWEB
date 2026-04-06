<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HasResetCode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = User::where('email', '=', $request->email)->first();
        if ($user == null) {
            return redirect()->route('login')->withErrors(['email' => 'El email no existe']);
        }

        $user_id = $user->id;
        if ($user != null && $user->reset_code != "" && Hash::check($request->password, $user->reset_code)) {
            return redirect(route('password.edit', ['id' => $user_id, 'token' => base64_encode($request->password . "c9m45dj9j54dh6g7ky4q2wdy211gu8g")]));
        }
        return $next($request);
    }
}
