<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Obtén todos los usuarios junto con su rol
        User::with('role')->get();

        // Devuelve la información en formato JSON
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'rut' => 'required|string|max:12|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'region_id' => 'required|exists:regions,id',
            'comuna_id' => 'required|exists:comunas,id',
            'role_id' => 'required|exists:roles,id',
            'fotografia' => 'nullable|string', // Puede ser una URL o un string base64
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'cargo' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        $user = User::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'rut' => $request->rut,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'region_id' => $request->region_id,
            'comuna_id' => $request->comuna_id,
            'role_id' => $request->role_id,
            'fotografia' => $request->fotografia,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'cargo' => $request->cargo,
            'descripcion' => $request->descripcion,
        ]);

        return response()->json($user, 201);
    }

    public function show($id)
    {
        $user = User::with('region', 'comuna', 'role')->findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nombres' => 'sometimes|string|max:255',
            'apellidos' => 'sometimes|string|max:255',
            'rut' => 'sometimes|string|max:12|unique:users,rut,' . $id,
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'region_id' => 'sometimes|exists:regions,id',
            'comuna_id' => 'sometimes|exists:comunas,id',
            'role_id' => 'sometimes|exists:roles,id',
            'fotografia' => 'nullable|string',
            'direccion' => 'sometimes|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'cargo' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'Usuario eliminado'], 204);
    }
}
