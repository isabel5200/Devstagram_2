<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;

class PerfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
    {
        // Convert username
        $request->request->add(['username' => Str::slug($request->username)]);

        // Validate
        $this->validate($request, [
            'username' => ['required', 'min:3', 'max:20', 'unique:users,username,' . auth()->user()->id, 'not_in: twitter,editar-perfil'],
            'email' => ['required', 'email', 'max:60', 'unique:users,email,' . auth()->user()->id]
        ]);

        // Save profile image
        if ($request->image) {
            $imagen = $request->file('image');

            $nombreImagen = Str::uuid() . "." . $imagen->extension();

            $imagenServidor = Image::make($imagen);
            $imagenServidor->fit(1000, 1000);

            $imagenPath = public_path('perfiles') . '/' . $nombreImagen;
            $imagenServidor->save($imagenPath);
        }

        // Check if the wants to change their password
        if ($request->actual_password) {
            // Check if the password is correct
            if (!Hash::check($request->actual_password, auth()->user()->password)) {
                return back()->with('message', 'Credenciales incorrectas');
            } else {
                $this->validate($request, [
                    'password' => ['required', 'confirmed', 'min:6']
                ]);

                $new_password = Hash::make($request->password);
            }
        }

        // Update data and save
        $usuario = User::find(auth()->user()->id);
        $usuario->username = $request->username;
        $usuario->imagen = $nombreImagen ?? auth()->user()->imagen ?? null;
        $usuario->email = $request->email;
        $usuario->password = $new_password ?? auth()->user()->password;

        $usuario->save();

        // Redirect to user's profile
        return redirect()->route('posts.index', $usuario->username);
    }
}
