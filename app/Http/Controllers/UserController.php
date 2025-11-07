<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        // Devuelve solo usuarios activos
        return User::where('estado', 1)->get();
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre'   => 'required|max:255',
            'correo'   => 'required|email|unique:users,email',
            'direccion'=> 'nullable|string|max:255',
            'telefono' => 'required|string|max:20',
            'rol'      => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $usuario = new User();
            $usuario->name = $request->nombre;
            $usuario->email = $request->correo;
            $usuario->direccion = $request->direccion;
            $usuario->telefono = $request->telefono;
            $usuario->role = $request->rol;
            $usuario->estado = 1; // activo
            $usuario->password = bcrypt('password'); // O define otra lógica
            $usuario->save();

            return response()->json(['message' => 'Usuario creado con éxito', 'data' => $usuario], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al guardar el usuario', 'details' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, User $usuario)
    {
        $validator = Validator::make($request->all(), [
            'nombre'   => 'required|max:255',
            'correo'   => 'required|email|unique:users,email,' . $usuario->id,
            'direccion'=> 'nullable|string|max:255',
            'telefono' => 'required|string|max:20',
            'rol'      => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $usuario->name = $request->nombre;
            $usuario->email = $request->correo;
            $usuario->direccion = $request->direccion;
            $usuario->telefono = $request->telefono;
            $usuario->role = $request->rol;
            $usuario->save();

            return response()->json(['message' => 'Usuario actualizado con éxito'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar el usuario', 'details' => $e->getMessage()], 500);
        }
    }

    public function destroy(User $usuario)
    {
        try {
            $usuario->estado = 0; // eliminación lógica
            $usuario->updated_at = now();
            $usuario->save();

            return response()->json(['message' => 'Usuario eliminado con éxito'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar el usuario', 'details' => $e->getMessage()], 500);
        }
    }
}
