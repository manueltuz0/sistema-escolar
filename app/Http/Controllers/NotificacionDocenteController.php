<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Docente;
use App\Models\NotificacionDocente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Throwable;

class NotificacionDocenteController extends Controller
{
    /**
     * Mostrar historial de notificaciones.
     */
    public function index()
    {
        $notificaciones = NotificacionDocente::with('evento')
            ->withCount('destinatarios')
            ->latest()
            ->paginate(10);

        return view('notificaciones.index', compact('notificaciones'));
    }

    /**
     * Mostrar formulario para crear una notificación.
     */
    public function create()
    {
        $eventos = Evento::latest()->get();

        $docentes = Docente::where('activo', true)
            ->whereNotNull('email')
            ->where('email', '<>', '')
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->get();

        return view('notificaciones.create', compact(
            'eventos',
            'docentes'
        ));
    }

    /**
     * Registrar y enviar una notificación.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'tipo' => 'required|in:evento,general',
            'evento_id' => 'nullable|exists:eventos,id',
            'asunto' => 'required|string|max:255',
            'mensaje' => 'required|string',
            'alcance' => 'required|in:todos,seleccionados',
            'docentes' => 'required_if:alcance,seleccionados|array',
            'docentes.*' => 'exists:docentes,id',
        ]);

        if ($datos['tipo'] === 'evento' && empty($datos['evento_id'])) {
            throw ValidationException::withMessages([
                'evento_id' => 'Debes seleccionar un evento.',
            ]);
        }

        if ($datos['tipo'] === 'general' && !empty($datos['evento_id'])) {
            throw ValidationException::withMessages([
                'evento_id' => 'Un aviso general no debe tener un evento relacionado.',
            ]);
        }

        // Obtener los destinatarios.
        $consulta = Docente::where('activo', true)
            ->whereNotNull('email')
            ->where('email', '<>', '');

        if ($datos['alcance'] === 'seleccionados') {
            $consulta->whereIn('id', $datos['docentes'] ?? []);
        }

        $docentes = $consulta
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->get();

        if ($docentes->isEmpty()) {
            throw ValidationException::withMessages([
                'docentes' => 'No hay docentes activos con correo electrónico para enviar la notificación.',
            ]);
        }

        $evento = null;

        if ($datos['tipo'] === 'evento') {
            $evento = Evento::findOrFail($datos['evento_id']);
        }

        // Crear el registro principal.
        $notificacion = NotificacionDocente::create([
            'evento_id' => $evento?->id,
            'user_id' => Auth::id(),
            'tipo' => $datos['tipo'],
            'asunto' => $datos['asunto'],
            'mensaje' => $datos['mensaje'],
            'estado' => 'pendiente',
        ]);

        // Preparar el contenido del correo.
        $contenido = $datos['mensaje'];

        if ($evento) {
            $contenido =
                "NOTIFICACIÓN DE EVENTO ESCOLAR\n\n" .
                "Evento: {$evento->nombre}\n" .
                "Tipo: {$evento->tipo}\n" .
                "Fecha de inicio: {$evento->fecha_inicio->format('d/m/Y H:i')}\n" .
                "Fecha de finalización: {$evento->fecha_fin->format('d/m/Y H:i')}\n" .
                "Lugar: {$evento->lugar}\n\n" .
                "Mensaje:\n{$datos['mensaje']}";
        } else {
            $contenido =
                "AVISO GENERAL ESCOLAR\n\n" .
                $datos['mensaje'];
        }

        $enviados = 0;
        $fallidos = 0;

        // Enviar individualmente a cada docente.
        foreach ($docentes as $docente) {

            $destinatario = $notificacion->destinatarios()->create([
                'docente_id' => $docente->id,
                'nombre_docente' => trim(
                    $docente->nombres . ' ' . $docente->apellidos
                ),
                'email' => $docente->email,
                'estado' => 'pendiente',
            ]);

            try {
                Mail::raw($contenido, function ($message) use ($docente, $datos) {
                    $message
                        ->to($docente->email, $docente->nombres . ' ' . $docente->apellidos)
                        ->subject($datos['asunto']);
                });

                $destinatario->update([
                    'estado' => 'enviado',
                    'error' => null,
                ]);

                $enviados++;

            } catch (Throwable $e) {

                $destinatario->update([
                    'estado' => 'fallido',
                    'error' => mb_substr($e->getMessage(), 0, 5000),
                ]);

                $fallidos++;
            }
        }

        // Actualizar el resultado general.
        if ($enviados > 0 && $fallidos === 0) {
            $estado = 'enviado';
        } elseif ($enviados > 0 && $fallidos > 0) {
            $estado = 'parcial';
        } else {
            $estado = 'fallido';
        }

        $notificacion->update([
            'estado' => $estado,
            'enviado_en' => $enviados > 0 ? now() : null,
        ]);

        return redirect()
            ->route('notificaciones.show', $notificacion->id)
            ->with(
                'success',
                "Proceso finalizado. Enviados: {$enviados}. Fallidos: {$fallidos}."
            );
    }

    /**
     * Mostrar detalles de una notificación.
     */
    public function show(string $id)
    {
        $notificacion = NotificacionDocente::with([
            'evento',
            'usuario',
            'destinatarios',
        ])->findOrFail($id);

        return view('notificaciones.show', compact('notificacion'));
    }
}
