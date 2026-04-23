<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function registrar(Request $request)
    {
        // 1. Validaciones (Mantenemos los nombres que envía tu frontend)
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,correo',
            // AQUÍ ESTÁ LA MAGIA: Agregamos unique:usuarios,telefono
            'celular' => 'required|digits:8|unique:usuarios,telefono', 
            'password' => 'required|min:8|regex:/[A-Z]/|regex:/[0-9]/',
            'foto_base64' => 'required|string'
        ], [
            // Mensajes de error personalizados
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'celular.unique' => 'Este número de celular ya está vinculado a otra credencial.', // <-- NUEVO MENSAJE
            'celular.digits' => 'El celular debe tener exactamente 8 dígitos.',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula y un número.'
        ]);

        // NUEVO: Concatenamos los apellidos para que encaje en la columna 'apellido'
        $apellidoCompleto = trim($request->apellido_paterno . ' ' . $request->apellido_materno);
        
        // NUEVO: Generamos un nombre_usuario automáticamente usando el correo (ej: joel123@gmail -> joel123)
        $nombreUsuarioGenerado = explode('@', $request->email)[0] . rand(10,99);

        // 2. Crear el usuario traduciendo al esquema de DBeaver
        Usuario::create([
            'rol_id'         => 2, // OJO: Asignamos un rol por defecto (ej. 2 = Paciente)
            'nombre_usuario' => $nombreUsuarioGenerado, 
            'nombre'         => $request->nombre,
            'apellido'       => $apellidoCompleto,
            'correo'         => $request->email,
            'telefono'       => $request->celular,
            'contrasena'     => bcrypt($request->password), 
            'foto_base64'    => $request->foto_base64,
        ]);

        return response()->json([
            'mensaje' => 'Usuario registrado con éxito'
        ], 201);
    }

    // Nuevo método para el login Zero-Click
    public function obtenerTodos()
    {
        // NUEVO: Obtenemos 'correo' en lugar de 'email'
        return Usuario::all(['correo as email', 'foto_base64']); 
    }

    // 1. EL NUEVO LOGIN BIOMÉTRICO (Paso 1 del 2FA)
    public function loginBiometrico(Request $request)
    {
        // NUEVO: Buscamos por la columna 'correo'
        $usuario = Usuario::where('correo', $request->email)->first();

        if ($usuario) {
            $codigo = rand(100000, 999999);
            
            $usuario->codigo_2fa = $codigo;
            $usuario->save();

            // NUEVO: Enviamos el correo usando la propiedad ->correo
            Mail::raw("Tu código de seguridad para iniciar sesión es: {$codigo}", function ($mensaje) use ($usuario) {
                $mensaje->to($usuario->correo)
                        ->subject('Código de Verificación 2FA');
            });

            Session::put('usuario_en_espera_2fa', $usuario->id);

            return response()->json([
                'mensaje' => 'Código enviado',
                'redirect' => '/verificar-2fa'
            ]);
        }

        return response()->json(['error' => 'No encontrado'], 404);
    }

    // 2. EL MÉTODO QUE VALIDA EL CÓDIGO FINALMENTE
    public function verificarCodigo(Request $request)
    {
        $usuarioId = Session::get('usuario_en_espera_2fa');
        
        if (!$usuarioId) {
            return redirect('/login')->withErrors('La sesión expiró. Vuelve a escanear tu rostro.');
        }

        $usuario = Usuario::find($usuarioId);

        if ($usuario->codigo_2fa === $request->codigo) {
            Auth::login($usuario);
            
            $usuario->codigo_2fa = null;
            $usuario->save();
            Session::forget('usuario_en_espera_2fa');

            return redirect('/dashboard');
        }

        return back()->withErrors(['codigo' => 'El código es incorrecto.']);
    }
}