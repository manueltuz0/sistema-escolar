<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EventoController extends Controller
{
    /**
     * Mostrar todos los eventos.
     */
    public function index()
    {
        $eventos = Evento::latest()
            ->paginate(10);

        return view('eventos.index', compact('eventos'));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        return view('eventos.create');
    }

    /**
     * Guardar un nuevo evento.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'lugar' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        $datos['estado'] = 'programado';

        Evento::create($datos);

        return redirect()
            ->route('eventos.index')
            ->with('success', 'El evento se registró correctamente.');
    }

    /**
     * Mostrar detalles de un evento.
     */
    public function show(string $id)
    {
        $evento = Evento::findOrFail($id);

        return view('eventos.show', compact('evento'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(string $id)
    {
        $evento = Evento::findOrFail($id);

        return view('eventos.edit', compact('evento'));
    }

    /**
     * Actualizar un evento.
     */
    public function update(Request $request, string $id)
    {
        $evento = Evento::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'lugar' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'observaciones' => 'nullable|string',
            'estado' => 'required|in:programado,finalizado,cancelado',
        ]);

        $evento->update($datos);

        return redirect()
            ->route('eventos.index')
            ->with('success', 'El evento se actualizó correctamente.');
    }

    /**
     * Eliminar un evento.
     */
    public function destroy(string $id)
    {
        $evento = Evento::findOrFail($id);

        $evento->delete();

        return redirect()
            ->route('eventos.index')
            ->with('success', 'El evento se eliminó correctamente.');
    }
    /**
 * Mostrar calendario mensual de eventos.
 */
public function calendario(Request $request)
{
    $mes = $request->query('mes');

    if (!$mes || !preg_match('/^\d{4}-\d{2}$/', $mes)) {
        $fecha = Carbon::now();
    } else {
        try {
            $fecha = Carbon::createFromFormat('!Y-m', $mes);

            if (!$fecha || $fecha->format('Y-m') !== $mes) {
                $fecha = Carbon::now();
            }
        } catch (\Exception $e) {
            $fecha = Carbon::now();
        }
    }

    $inicioMes = $fecha->copy()->startOfMonth();
    $finMes = $fecha->copy()->endOfMonth();

    $eventos = Evento::where('fecha_inicio', '<=', $finMes)
        ->where('fecha_fin', '>=', $inicioMes)
        ->orderBy('fecha_inicio')
        ->get();

    return view('eventos.calendario', compact(
        'eventos',
        'fecha',
        'inicioMes',
        'finMes'
    ));
}
}
