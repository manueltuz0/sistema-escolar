<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // Cuentas principales que no podrán desactivarse.
    private array $cuentasProtegidas = [
        'miguel.aguilar.director@pruebas.com',
        'irkcoordinacion@gmail.com',
        'rudy.fernando.docente@pruebas.com',
    ];

    /**
     * Mostrar usuarios.
     */
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');

        $usuarios = User::with('rol')
            ->when($busqueda, function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('name', 'like', "%{$busqueda}%")
                      ->orWhere('email', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'busqueda'));
    }

    /**
     * Formulario para crear usuarios.
     */
    public function create()
    {
        $roles = Rol::whereIn('id', [2, 3, 4])
            ->orderBy('nombre')
            ->get();

        return view('usuarios.create', compact('roles'));
    }

    /**
     * Registrar un usuario.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role_id' => ['required', Rule::in([2, 3, 4])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $datos['activo'] = true;

        User::create($datos);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    /**
     * Consultar usuario.
     */
    public function show(string $id)
    {
        $usuario = User::with('rol')->findOrFail($id);

        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Formulario para editar usuario.
     */
    public function edit(string $id)
    {
        $usuario = User::findOrFail($id);

        $roles = Rol::whereIn('id', [2, 3, 4])
            ->orderBy('nombre')
            ->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar usuario.
     */
    
public function update(Request $request, string $id)
{
    $usuario = User::findOrFail($id);

    $esCuentaProtegida = in_array(
        $usuario->email,
        $this->cuentasProtegidas,
        true
    );

    $reglas = [
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($usuario->id),
        ],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ];

    if (!$esCuentaProtegida) {
        $reglas['role_id'] = ['required', Rule::in([2, 3, 4])];
    }

    $datos = $request->validate($reglas);

    if ($esCuentaProtegida) {
        if ($datos['email'] !== $usuario->email) {
            return back()
                ->withInput()
                ->with('error', 'No se puede cambiar el correo de una cuenta principal.');
        }

        unset($datos['role_id']);
    }

    if (empty($datos['password'])) {
        unset($datos['password']);
    }

    $usuario->update($datos);

    return redirect()
        ->route('usuarios.index')
        ->with('success', 'Usuario actualizado correctamente.');
}


    /**
     * Desactivar usuario sin eliminarlo.
     */
    public function destroy(string $id)
    {
        $usuario = User::findOrFail($id);

        if (in_array($usuario->email, $this->cuentasProtegidas, true)) {
            return back()->with(
                'error',
                'No se permite desactivar una de las tres cuentas principales.'
            );
        }

        $usuario->update(['activo' => false]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario desactivado correctamente.');
    }

    /**
 * Reactivar una cuenta de usuario.
 */
public function activar(string $id)
{
    $usuario = User::findOrFail($id);

    $usuario->update([
        'activo' => true,
    ]);

    return redirect()
        ->route('usuarios.index')
        ->with('success', 'Usuario reactivado correctamente.');
}
}
