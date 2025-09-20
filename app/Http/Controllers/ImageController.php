<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ImageController extends Controller
{
    /**
     * Muestra la vista del formulario de login.
     */
    public function showLogin()
    {
        return view('acceso');
    }

    /**
     * Muestra la vista del formulario de registro.
     */
    public function show()
    {
        return view('registro');
    }

    public function create(Request $request)
    {
        // La validación no cambia
        $request->validate([
            'name' => 'required|max:25',
            'email' => 'required|unique:users|email',
            'password' => 'required|confirmed|min:8',
            'img' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // La creación del usuario no cambia
        $user = User::create([
            'name' => $request->name,
            'rol' => 'usuario',
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->hasFile('img')) {
            $imagen = $request->file('img');
            $nombreImagen = time().'_'.$imagen->getClientOriginalName();
            $directorioDestino = public_path('imagenes/imgusuario');

            // --- INICIO DE LA VALIDACIÓN AÑADIDA ---

            // Verificamos si el directorio NO existe
            if (! is_dir($directorioDestino)) {
                // Si no existe, lo creamos con permisos de escritura
                // El 'true' al final permite crear directorios anidados (recursivo)
                mkdir($directorioDestino, 0755, true);
            }

            // --- FIN DE LA VALIDACIÓN AÑADIDA ---

            // Ahora que estamos seguros de que el directorio existe, movemos la imagen
            $imagen->move($directorioDestino, $nombreImagen);

            $rutaParaDB = 'imagenes/imgusuario/'.$nombreImagen;

            Image::create([
                'ruta' => $rutaParaDB,
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('index')->with('creado', 'Usuario creado con éxito');
    }

    public function validar(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:3',
            ]);

            if (Auth::attempt($request->only(['email', 'password']))) {
                $request->session()->regenerate();

                $persona = Auth::user();
                $imagen = Image::where('user_id', $persona->id)->first();

                if (! $imagen) {
                    // Si el usuario no tiene imagen, asignar una por defecto
                    $imagen = new Image;
                    $imagen->ruta = 'imagenes/img/default.jpg'; // Asegúrate de tener esta imagen por defecto
                }

                return view('inicio', compact('persona', 'imagen'));
            }

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Las credenciales proporcionadas no son correctas');

        } catch (\Exception $e) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Ha ocurrido un error durante la autenticación');

        }
    }
}
