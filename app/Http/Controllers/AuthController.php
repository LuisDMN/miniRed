<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password; // reglas de contraseña
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    // =====================================================
    //  REGISTRO
    // =====================================================

    /** Muestra el formulario de registro (GET /register) */
    public function showRegister()
    {
        return view('auth.register');
    }

    /** Procesa el registro (POST /register) */
        /** Procesa el registro (POST /register) — Guía 07: con RegisterRequest */
    public function register(RegisterRequest $request)
    {
        $datos = $request->validated();

        $user = User::create([
            'name'     => $datos['name'],
            'email'    => $datos['email'],
            // SIEMPRE hasheamos la contraseña, nunca la guardamos en texto plano.
            'password' => Hash::make($datos['password']),
            'bio'      => $datos['bio'] ?? null,
            // (el avatar se procesará en la Guía 08)
        ]);

        auth()->login($user);

        // Checklist de la Guía 05: regenerar la sesión tras registrar.
        $request->session()->regenerate();

        // Unidad IV: el usuario nuevo entra directo a la SPA.
        return redirect()->route('spa');
    }

    // =====================================================
    //  LOGIN
    // =====================================================

    /** Muestra el formulario de login (GET /login) */
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Procesa el login (POST /login) */
    public function login(Request $request)
    {
        // 1) Validar la entrada.
        $credenciales = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2) ¿Marcó "recordarme"? (checkbox opcional)
        $remember = $request->boolean('remember');

        // 3) Intentar autenticar.
        //    Auth::attempt():
        //      - busca un usuario con ese email
        //      - compara la contraseña con el hash usando Hash::check() POR DENTRO
        //      - si coincide, inicia la sesión y devuelve true
        if (Auth::attempt($credenciales, $remember)) {

            // 4) Login correcto: regenerar la sesión (seguridad).
            $request->session()->regenerate();

            // 5) Redirigir a donde el usuario quería ir, o al inicio.
            //    intended() recuerda la URL protegida que intentó visitar.
            // Unidad IV: tras iniciar sesión, a la SPA (si venía de una URL protegida, a esa).
            return redirect()->intended(route('spa'));
        }

        // 6) Credenciales inválidas: volver atrás con un error.
        //    withErrors + onlyInput reponen el email escrito (no la contraseña).
        return back()
            ->withErrors([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ])
            ->onlyInput('email');
    }

    // =====================================================
    //  LOGOUT
    // =====================================================

    /** Cierra la sesión (POST /logout) */
    public function logout(Request $request)
    {
        // 1) Cerrar la sesión del usuario (lo "desloguea").
        Auth::logout();

        // 2) Invalidar la sesión actual (borra todos sus datos).
        $request->session()->invalidate();

        // 3) Regenerar el token CSRF (seguridad).
        $request->session()->regenerateToken();

        // 4) Mandar al login.
        return redirect()->route('login')
            ->with('status', 'Sesión cerrada correctamente.');
    }
}