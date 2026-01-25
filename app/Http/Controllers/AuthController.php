<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.auth');
    }

    public function register(Request $request)
    {
    
        $request->validate([
            'username' => 'required|unique:users',
            'password' => [
                'required',
                'string',
                'min:8', 
                'regex:/[a-z]/', 
                'regex:/[!@#$%^&*()_+{}\[\]:;"\'<>,.?~`]/', 
            ],
            'password_confirmation' => 'required|same:password',
            'email' => 'required|email|unique:users',
            'nombre' => 'required',
            'apellido' => 'required',
        ]);

        $user = new User();
        $user->username = $request->username;
        $user->password = bcrypt($request->password);
        $user->nivel_id = 1;
        $user->email = $request->email;
        $user->nombre = $request->nombre;
        $user->apellido = $request->apellido;
        $user->save();


        return redirect()->route('login')->with('success', 'Registro exitoso. Por favor inicia sesión.');
    }

    public function showLoginForm()
    {
        return view('auth.auth');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
        'username' => 'required',
        'password' => 'required',
        ], [
            'username.required' => 'El campo usuario es obligatorio.',
            'password.required' => 'El campo contraseña es obligatorio.',
        ]);
        
        if ($validator->fails()) {
            // Unimos todos los errores en un solo texto
            $messages = implode(' ', $validator->errors()->all());

            return redirect()->route('login')
                ->with('error', $messages)
                ->withInput();
        }

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->nivel_id == 1) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Tu usuario no tiene permisos para acceder 🚫');
            }

            if (in_array($user->nivel_id, [2, 3])) {
                return redirect()->intended('/home')
                    ->with('success', '¡Bienvenido de nuevo ' . $user->nombre . '! 👋');
            }

            if ($user->nivel_id == 4) {
                return redirect()->intended('/home')
                    ->with('success', '¡Bienvenido Programador! 💻🔥');
            }
        }

        return redirect()->route('login')
            ->with('error', 'Credenciales incorrectas. Por favor, intenta nuevamente ❌')
            ->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Has cerrado sesión exitosamente.');
    }

    public function validateUsername(Request $request)
    {
        $usernameExists = User::where('username', $request->username)->exists();
        return response()->json(!$usernameExists); 
    }
    public function validateEmail(Request $request)
    {
        $emailExists = User::where('email', $request->email)->exists();
        return response()->json(!$emailExists);
    }

}

