<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [], [
            'email' => 'correo electrónico',
            'password' => 'contraseña',
        ]);

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña no coinciden con ninguna cuenta.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('panel'))
            ->with('exito', 'Sesión iniciada. Bienvenido de nuevo.');
    }

    public function registroForm()
    {
        return view('auth.register');
    }

    public function registro(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed', Password::defaults()],
        ], [], [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
        ]);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'rol' => User::ROL_ESPECTADOR,
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('panel')
            ->with('exito', 'Tu cuenta fue creada. Ya podés consultar la cartelera completa.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('cartelera')
            ->with('exito', 'Cerraste sesión correctamente.');
    }
}
