<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password; // reglas de contraseña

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
    public function register(Request $request)
    {
        // 1) VALIDACIÓN de los datos del formulario.
        //    Si falla, Laravel redirige atrás con los errores automáticamente.
        $datos = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            // 'confirmed' exige un campo password_confirmation igual a password
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // 2) CREAR el usuario.
        //    OJO con el hashing: aquí lo hacemos EXPLÍCITO con Hash::make().
        //    Si tu modelo tiene el cast 'password' => 'hashed', elimina el
        //    Hash::make() de abajo para no hashear dos veces.
        $user = User::create([
            'name'     => $datos['name'],
            'email'    => $datos['email'],
            'password' => Hash::make($datos['password']), // contraseña -> hash
            // avatar y bio quedan null por ahora; se completan luego en el perfil
        ]);

        // 3) INICIAR SESIÓN automáticamente tras registrarse.
        //    (Comodidad: el usuario no tiene que loguearse a mano justo después.)
        Auth::login($user);

        // 4) Regenerar la sesión por seguridad (previene fijación de sesión).
        $request->session()->regenerate();

        // 5) Redirigir al muro de MiniRed.
        return redirect()->route('inicio')
            ->with('status', '¡Bienvenido a MiniRed, ' . $user->name . '!');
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
            return redirect()->intended(route('inicio'));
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