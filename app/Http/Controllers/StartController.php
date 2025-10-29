<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\DB;

class StartController extends Controller
{
    public function __invoke(){
        return 'hola';
    }

    //Función para cerrar sesión

    public function close(Request $request){

        Auth::logout();

        return redirect('/sesion');
    }

    //Función para cargar la vista de iniciar sesión

    public function sesion(){

        return view('start.inicio_sesion');
    }

    //Función para cargar la vista de registro

    public function registro(){
        return view('start.registro');
    }

    //Función para validar el inicio de sesión de un usuario

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required',
            'clave' => 'required',
        ]);
    
        $usuario = Usuario::where('correo', $request->correo)->first();
    
        if (!$usuario) {
            return back()->with('error1', 'Este usuario no está registrado');
        }
    
        if (!Hash::check($request->clave, $usuario->clave)) {
            return back()->with('error2', 'Usuario o clave incorrecta, intente de nuevo');
        }
    
        Auth::login($usuario);
        return redirect('/home');
    }

    //Función para guardar el registro de los usuarios

    public function guardar_registro(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|unique:Usuarios',
            'nombre_usuario' => 'required',
            'correo' => 'required|email|unique:Usuarios',
            'clave' => 'required|min:6|confirmed',
        ], [
            'id_usuario.unique' => 'Este número de documento ya está registrado.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'clave.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        $usuario = Usuario::create([
            'id_usuario' => $request->id_usuario,
            'nombre_usuario' => $request->nombre_usuario,
            'correo' => $request->correo,
            'clave' => Hash::make($request->clave),
        ]);

        Auth::login($usuario);
        return redirect('/sesion')->with('alerta3', 'El usuario ha sido registrado correctamente');
    }

    //Función para cargar la vista de recuperar contraseña

    public function recuperarContrasena()
    {
        return view('start.recuperar_contrasena');
    }

    //Función para enviar enlace de recuperación de contraseña al gmail registrado

    public function enviarEnlaceRecuperacion(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
        ]);
    
        $usuario = Usuario::where('correo', $request->correo)->first();
    
        if (!$usuario) {
            return back()->with('error3', 'No se encontró ningún usuario con ese correo electrónico.');
        }
    
        $token = Str::random(60);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['correo' => $request->correo],
            ['token' => $token, 'created_at' => now()] 
        );
    
        $enlace = url('/resetear_contrasena/' . $token);
    
        Mail::to($request->correo)->send(new PasswordResetMail($enlace));

        return back()->with('alerta', 'Te hemos enviado un enlace para recuperar tu contraseña.');
    }

    //Función para cargar la vista donde se cambia la contraseña

    public function resetearContrasena($token)
    {
        return view('start.resetear_contrasena', ['token' => $token]);
    }
    
    //Función para actualizar la contraseña

    public function actualizarContrasena(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'clave' => 'required|confirmed|min:6',
        ]);

        $tokenRecord = DB::table('password_reset_tokens')->where('token', $request->token)->first();

        if (!$tokenRecord) {
            return back()->with('error_token', 'Token de recuperación no válido.');
        }

        $usuario = Usuario::where('correo', $tokenRecord->correo)->first();

        if (!$usuario) {
            return back()->with('error_usuario', 'No se encontró el usuario.');
        }

        $usuario->clave = Hash::make($request->clave);
        $usuario->save();

        DB::table('password_reset_tokens')->where('token', $request->token)->delete();

        return redirect('/sesion')->with('alerta2', 'Tu contraseña ha sido actualizada.');
    }

    //Función para cargar la vista del perfil

    public function perfil()
    {
        $usuario = Auth::user();
        return view('home.perfil', compact('usuario'));
    }

    //Función para actualizar el registro de un usuario mediante el método put

    public function perfil_update(Request $request, $id_usuario)
    {
        $usuario = Usuario::find($id_usuario);

        $request->validate([
            'nombre_usuario' => 'required|max:40',
            'correo' => 'required|email|max:50',
            'clave' => 'required',
            'nueva_clave' => 'nullable|min:6|confirmed',
        ]);

        if (!Hash::check($request->clave, $usuario->clave)) {
            return back()->with('error', 'La contraseña actual es incorrecta.');
        }

        $usuario->nombre_usuario = $request->nombre_usuario;
        $usuario->correo = $request->correo;

        if ($request->nueva_clave) {
            $usuario->clave = Hash::make($request->nueva_clave);
        }

        $usuario->save();

        return redirect()->route('vista_perfil')->with('success', 'Perfil actualizado correctamente.');
    }

}
