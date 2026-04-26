<?php


namespace App\Http\Controllers\Auth;
use App\Models\Registro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UsuarioController extends Controller
{

    public function index()
    {
        $usuarios = Registro::all();
        return response()->json($usuarios, 200);
    }

    public function store(Request $request)
    {
        try {
            $user = Registro::create([
                'nombre'              => $request->nombre,
                'identificador_unico' => $request->email, 
                'password'            => Hash::make($request->password ?? '123'), 
                'estado'              => 'activo',
                'telefono'            => $request->telefono,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'direccion'           => $request->direccion,
                'genero'              => $request->genero ?? 'otro',
                'terminos_aceptados'  => 1
            ]);

            return response()->json(['message' => 'Usuario creado', 'user' => $user], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo crear', 'detalle' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
        {
            try {
                $user = Registro::findOrFail($id);
                
                $user->update([
                    'nombre'           => $request->nombre,
                    'telefono'         => $request->telefono,
                    'estado'           => $request->estado,
                    'direccion'        => $request->direccion,
                    'fecha_nacimiento' => $request->fecha_nacimiento,
                    'identificador_unico' => $request->identificador_unico ?? $user->identificador_unico,
                ]);

                return response()->json([
                    'message' => 'Usuario actualizado con éxito', 
                    'user' => $user
                ], 200);

            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'No se pudo actualizar',
                    'detalle' => $e->getMessage()
                ], 500);
            }
        }
    public function destroy($id)
    {
        $user = Registro::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'Usuario eliminado']);
    }

    public function updateAvatar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $user = $request->user();

        if ($request->hasFile('imagen')) {
            if ($user->url_imagen) {
                Storage::disk('public')->delete($user->url_imagen);
            }

            $path = $request->file('imagen')->store('avatars', 'public');

            $user->url_imagen = $path;
            $user->save();

            return response()->json([
                'message' => 'Imagen actualizada',
                'url_imagen' => asset('storage/' . $path)
            ], 200);
        }

        return response()->json(['error' => 'No se recibió ninguna imagen'], 400);
    }
}