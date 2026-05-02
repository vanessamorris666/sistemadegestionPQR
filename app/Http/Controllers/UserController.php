<?php

namespace App\Http\Controllers;

use App\Models\Inspector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Mostrar listado de usuarios (solo inspectores, los admins se manejan aparte)
    public function index()
    {
        $usuarios = User::where('role', 'inspector')->orderBy('created_at', 'desc')->get();
        return view('admin.usuarios', compact('usuarios'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('admin.usuarios.create');
    }

    // Guardar nuevo inspector
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'inspector',
            'is_active' => true,
        ]);

        // Crear registro en inspectores
        Inspector::create([
            'user_id' => $user->id,
            'disponible' => true,
        ]);

        return redirect()->route('admin.usuarios')->with('success', 'Inspector creado correctamente');
    }

    public function edit($id)
    {
        $usuario = User::with('inspector')->findOrFail($id);

        // Siempre devolver JSON para peticiones AJAX
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'id' => $usuario->id,
                'name' => $usuario->name,
                'email' => $usuario->email,
                'disponible' => $usuario->inspector?->disponible ?? false,
                'is_active' => $usuario->is_active,
            ]);
        }

        // Si alguien accede directamente desde el navegador (no AJAX)
        return view('admin.usuarios.edit', compact('usuario'));
    }

    // Actualizar usuario
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'disponible' => 'boolean',
        ]);

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->is_active = $request->has('is_active');

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        // Actualizar disponibilidad en tabla inspectores
        if ($usuario->inspector) {
            $usuario->inspector->disponible = $request->has('disponible');
            $usuario->inspector->save();
        }

        return redirect()->route('admin.usuarios')->with('success', 'Inspector actualizado correctamente');
    }

    // Eliminar usuario
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        // Verificar que no tenga quejas asignadas activas
        $quejasActivas = $usuario
            ->inspector
            ?->quejas()
            ->whereIn('estado_actual', ['recibida', 'en_proceso'])
            ->count();

        if ($quejasActivas > 0) {
            return redirect()->route('admin.usuarios')->with('error', 'No se puede eliminar un inspector con quejas activas.');
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios')->with('success', 'Inspector eliminado correctamente');
    }
}
