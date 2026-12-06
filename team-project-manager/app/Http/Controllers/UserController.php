<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->withCount(['managedProjects', 'collaboratingProjects', 'assignedTasks'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nombre', 'like', "%{$search}%")
                        ->orWhere('apellido', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('telefono', 'like', "%{$search}%");
                });
            })
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'\-]+$/u'],
            'apellido' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'\-]+$/u'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,username'],
            'telefono' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
        ], [
            'nombre.regex' => 'El nombre solo puede contener letras y espacios.',
            'apellido.regex' => 'El apellido solo puede contener letras y espacios.',
            'username.regex' => 'El nombre de usuario solo permite letras, números, puntos, guiones y guion bajo.',
            'telefono.regex' => 'El teléfono debe contener entre 7 y 20 caracteres numéricos válidos.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        User::create([
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'email' => strtolower($validated['email']),
            'username' => $validated['username'],
            'telefono' => $validated['telefono'],
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario registrado exitosamente.');
    }

    public function show(User $usuario): View
    {
        $usuario->loadCount(['managedProjects', 'collaboratingProjects', 'assignedTasks']);

        return view('users.show', [
            'usuario' => $usuario,
        ]);
    }

    public function edit(User $usuario): View
    {
        return view('users.edit', [
            'usuario' => $usuario,
        ]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'\-]+$/u'],
            'apellido' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'\-]+$/u'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario->id)],
            'username' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/', Rule::unique('users', 'username')->ignore($usuario->id)],
            'telefono' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'password' => ['nullable', 'string', 'min:6', 'max:100', 'confirmed'],
        ], [
            'nombre.regex' => 'El nombre solo puede contener letras y espacios.',
            'apellido.regex' => 'El apellido solo puede contener letras y espacios.',
            'username.regex' => 'El nombre de usuario solo permite letras, números, puntos, guiones y guion bajo.',
            'telefono.regex' => 'El teléfono debe contener entre 7 y 20 caracteres numéricos válidos.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'email' => strtolower($validated['email']),
            'username' => $validated['username'],
            'telefono' => $validated['telefono'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $usuario->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        if ((int) Auth::id() === (int) $usuario->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
        }

        if ($usuario->managedProjects()->exists()) {
            return back()->with('error', 'No se puede eliminar este usuario porque es encargado de uno o más proyectos.');
        }

        $nombre = $usuario->nombre_completo;
        $usuario->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "Usuario {$nombre} eliminado correctamente.");
    }
}
