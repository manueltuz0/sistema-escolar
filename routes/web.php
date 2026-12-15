<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\AsignacionMateriaController;
use App\Http\Controllers\CargaAcademicaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\TutoriaController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\PrestamoEquipoController;
use App\Http\Controllers\EquipoTecnologicoController;
use App\Http\Controllers\ReservacionEquipoController;
use App\Http\Controllers\CitatorioController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CicloEscolarController;
use App\Http\Controllers\CicloAnualController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\PruebaCorreoController;
use App\Http\Controllers\NotificacionDocenteController;
use App\Http\Controllers\DisponibilidadDocenteController;
use App\Http\Controllers\DistribucionCargaController;
use App\Http\Controllers\GeneradorHorarioController;
use App\Http\Controllers\RecuperacionOrdinarioController;
use App\Http\Controllers\UsuarioController;

// Controladores de tutorías
use App\Http\Controllers\ActividadTutoriaController;
use App\Http\Controllers\SeguimientoTutoriaController;
use App\Http\Controllers\ExpedienteTutoriaController;

// Modelos utilizados en el dashboard
use App\Models\Horario;
use App\Models\AsignacionMateria;

/*
|--------------------------------------------------------------------------
| CERRAR SESIÓN
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PÁGINA PRINCIPAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD PRINCIPAL
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    $horarios = Horario::with([
        'asignacionMateria.docente',
        'asignacionMateria.materia',
        'asignacionMateria.grupo',
    ])
        ->orderBy('hora_inicio')
        ->get();

    $asignaciones = AsignacionMateria::with([
        'docente',
        'materia',
        'grupo',
        'cicloEscolar',
    ])->get();

    return view('dashboard', compact(
        'horarios',
        'asignaciones'
    ));

})->middleware(['auth', 'autorizado'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'autorizado'])->group(function () {

// CONTROL DE USUARIOS POR ROLES
Route::resource('usuarios', UsuarioController::class);

Route::patch('usuarios/{id}/activar', [UsuarioController::class, 'activar'])
    ->name('usuarios.activar');
/*
|--------------------------------------------------------------------------
| RECUPERACIÓN Y ORDINARIO
|--------------------------------------------------------------------------
*/

Route::prefix('recuperacion-ordinario')
    ->name('recuperacion-ordinario.')
    ->group(function () {

        // Listado principal
        Route::get('/', [RecuperacionOrdinarioController::class, 'index'])
            ->name('index');

        // Formulario de registro
        Route::get('/crear', [RecuperacionOrdinarioController::class, 'crear'])
            ->name('crear');

        // Buscar alumnos
        Route::get('/buscar-alumnos', [RecuperacionOrdinarioController::class, 'buscarAlumno'])
            ->name('buscar-alumnos');

        // Buscar materias del grupo del alumno
        Route::get('/buscar-materias', [RecuperacionOrdinarioController::class, 'buscarMaterias'])
            ->name('buscar-materias');

        // Registrar inscripción
        Route::post('/', [RecuperacionOrdinarioController::class, 'guardar'])
            ->name('guardar');

        // Editar inscripción
        Route::get('/{inscripcion}/editar', [RecuperacionOrdinarioController::class, 'editar'])
            ->whereNumber('inscripcion')
            ->name('editar');

        // Actualizar inscripción
        Route::put('/{inscripcion}', [RecuperacionOrdinarioController::class, 'actualizarInscripcion'])
            ->whereNumber('inscripcion')
            ->name('actualizar-inscripcion');

        // Eliminar inscripción
        Route::delete('/{inscripcion}', [RecuperacionOrdinarioController::class, 'eliminarInscripcion'])
            ->whereNumber('inscripcion')
            ->name('eliminar-inscripcion');

        // Editar materia de recuperación
        Route::get('/materias/{materiaRecuperacion}/editar', [RecuperacionOrdinarioController::class, 'editarMateria'])
            ->whereNumber('materiaRecuperacion')
            ->name('editar-materia');

        // Actualizar materia de recuperación
        Route::put('/materias/{materiaRecuperacion}', [RecuperacionOrdinarioController::class, 'actualizarMateria'])
            ->whereNumber('materiaRecuperacion')
            ->name('actualizar-materia');

        // Eliminar materia de una inscripción
        Route::delete('/materias/{materiaRecuperacion}', [RecuperacionOrdinarioController::class, 'eliminarMateria'])
            ->whereNumber('materiaRecuperacion')
            ->name('eliminar-materia');

        // Registrar calificaciones de Recuperación y Ordinario
        Route::patch('/materias/{materiaRecuperacion}/calificacion', [RecuperacionOrdinarioController::class, 'actualizarCalificacion'])
            ->whereNumber('materiaRecuperacion')
            ->name('actualizar-calificacion');

        // Consultar inscripción (siempre al final)
        Route::get('/{inscripcion}', [RecuperacionOrdinarioController::class, 'mostrar'])
            ->whereNumber('inscripcion')
            ->name('mostrar');

            Route::get('/historial', [RecuperacionOrdinarioController::class, 'historial'])
    ->name('historial');

Route::get('/historial/{inscripcion}', [RecuperacionOrdinarioController::class, 'historialDetalle'])
    ->whereNumber('inscripcion')
    ->name('historial-detalle');

    });


   
    /*
    |--------------------------------------------------------------------------
    | PERFIL
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE ALUMNOS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/alumnos/exportar',
        [AlumnoController::class, 'exportar']
    )->name('alumnos.exportar');

    Route::post(
        '/alumnos/importar',
        [AlumnoController::class, 'importar']
    )->name('alumnos.importar');

    Route::resource('alumnos', AlumnoController::class);
   
Route::get(
    '/alumnos/{id}/historial-academico',
    [AlumnoController::class, 'historialAcademico']
)->name('alumnos.historial-academico');


    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE GRUPOS
    |--------------------------------------------------------------------------
    */
    Route::resource('grupos', GrupoController::class);

    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE PROMOCIÓN
    |--------------------------------------------------------------------------
    */

    Route::get('/promocion', [PromocionController::class, 'index'])
        ->name('promocion.index');

    Route::post('/promocion/previsualizar', [PromocionController::class, 'previsualizar'])
        ->name('promocion.previsualizar');

    Route::post('/promocion/guardar', [PromocionController::class, 'guardar'])
        ->name('promocion.guardar');
    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE MATERIAS
    |--------------------------------------------------------------------------
    */

    Route::resource('materias', MateriaController::class);

    /*
    |--------------------------------------------------------------------------
    | GESTIÓN DE DOCENTES
    |--------------------------------------------------------------------------
    */

    Route::post(
        'docentes/importar',
        [DocenteController::class, 'importar']
    )->name('docentes.importar');

    Route::get(
        'docentes/exportar',
        [DocenteController::class, 'exportar']
    )->name('docentes.exportar');

    Route::get(
        'docentes/plantilla',
        [DocenteController::class, 'descargarPlantilla']
    )->name('docentes.plantilla');

    Route::resource('docentes', DocenteController::class);

/*
|--------------------------------------------------------------------------
| ASIGNACIÓN DE MATERIAS
|--------------------------------------------------------------------------
*/

Route::resource(
    'asignaciones_materias',
    AsignacionMateriaController::class
);


/*
|--------------------------------------------------------------------------
| CARGA ACADÉMICA
|--------------------------------------------------------------------------
*/

Route::resource(
    'cargas-academicas',
    CargaAcademicaController::class
)->only([
    'index',
    'create',
    'store',
    'show',
])->parameters([
    'cargas-academicas' => 'carga_academica',
]);

/*
|--------------------------------------------------------------------------
| DISTRIBUCIÓN DE CARGA ACADÉMICA
|--------------------------------------------------------------------------
*/

Route::get(
    'cargas-academicas/{carga_academica}/materias/{carga_academica_materia}/distribucion',
    [DistribucionCargaController::class, 'show']
)->name('distribucion-carga.show');

Route::post(
    'cargas-academicas/{carga_academica}/materias/{carga_academica_materia}/distribucion',
    [DistribucionCargaController::class, 'store']
)->name('distribucion-carga.store');

Route::put(
    'distribuciones-carga/{distribucion}',
    [DistribucionCargaController::class, 'update']
)->name('distribucion-carga.update');

Route::delete(
    'distribuciones-carga/{distribucion}',
    [DistribucionCargaController::class, 'destroy']
)->name('distribucion-carga.destroy');


/*
|--------------------------------------------------------------------------
| DISPONIBILIDAD DE HORARIO DE DOCENTES
|--------------------------------------------------------------------------
*/

Route::resource(
    'disponibilidades-docentes',
    DisponibilidadDocenteController::class
)->except(['show']);

/*
|--------------------------------------------------------------------------
| HORARIOS
|--------------------------------------------------------------------------
*/

Route::get(
    '/horarios/captura-rapida',
    [HorarioController::class, 'capturaRapida']
)->name('horarios.captura-rapida');

Route::post(
    '/horarios/captura-rapida',
    [HorarioController::class, 'guardarCapturaRapida']
)->name('horarios.guardar-captura-rapida');

Route::put(
    '/horarios/captura-rapida/{horario}',
    [HorarioController::class, 'actualizarCapturaRapida']
)->name('horarios.captura-rapida.actualizar');

Route::delete(
    '/horarios/captura-rapida/{horario}',
    [HorarioController::class, 'eliminarCapturaRapida']
)->name('horarios.captura-rapida.eliminar');

Route::get(
    '/horarios/grupo/{grupo}/imprimir',
    [HorarioController::class, 'imprimirGrupo']
)->name('horarios.imprimir-grupo');

Route::get(
    '/horarios/docente/{docente}/imprimir',
    [HorarioController::class, 'imprimirDocente']
)->name('horarios.imprimir-docente');


/*
|--------------------------------------------------------------------------
| GENERADOR AUTOMÁTICO DE HORARIOS
|--------------------------------------------------------------------------
*/

Route::get(
    '/horarios/generador',
    [GeneradorHorarioController::class, 'index']
)->name('horarios.generador');

Route::post(
    '/horarios/generador/parcial',
    [GeneradorHorarioController::class, 'generarParcial']
)->name('horarios.generador.parcial');

Route::post(
    '/horarios/generador/completa',
    [GeneradorHorarioController::class, 'generarCompleta']
)->name('horarios.generador.completa');

Route::post(
    '/horarios/generador/{propuesta}/aplicar',
    [GeneradorHorarioController::class, 'aplicar']
)->name('horarios.generador.aplicar');


    /*CITATORIOS*/

    Route::resource('citatorios', CitatorioController::class);

    Route::post(
        '/citatorios/{citatorio}/notificar',
        [CitatorioController::class, 'notificar']
    )->name('citatorios.notificar');
   /*
|--------------------------------------------------------------------------
| EVENTOS Y ACTIVIDADES ESCOLARES
|--------------------------------------------------------------------------
*/
Route::get(
    '/eventos/calendario',
    [EventoController::class, 'calendario']
)->name('eventos.calendario');

Route::resource('eventos', EventoController::class);

Route::get('/prueba-correo', [PruebaCorreoController::class, 'enviar'])
    ->name('prueba.correo');

    /*
    |--------------------------------------------------------------------------
    | INCIDENCIAS
    |--------------------------------------------------------------------------
    */

    Route::resource('incidencias', IncidenciaController::class);

    /*CALIFICACIONES*/

Route::get(
    '/calificaciones',
    [CalificacionController::class, 'index']
)->name('calificaciones.index');

Route::post(
    '/calificaciones',
    [CalificacionController::class, 'store']
)->name('calificaciones.store');

Route::get(
    '/calificaciones/boleta/{alumno}',
    [CalificacionController::class, 'boleta']
)->name('calificaciones.boleta');
    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE TUTORÍAS
    |--------------------------------------------------------------------------
    */

    // Actividades grupales
    Route::resource(
        'tutorias/actividades',
        ActividadTutoriaController::class
    )->names('tutorias.actividades');

    // Listado de expedientes
    Route::get(
        'tutorias/expedientes',
        [ExpedienteTutoriaController::class, 'index']
    )->name('tutorias.expedientes.index');

    // Expediente individual del alumno
    Route::get(
        'tutorias/alumnos/{alumno}/expediente',
        [ExpedienteTutoriaController::class, 'show']
    )->name('tutorias.expedientes.show');

    // Registrar seguimientos
    Route::post(
        'tutorias/{tutoria}/seguimientos',
        [SeguimientoTutoriaController::class, 'store']
    )->name('tutorias.seguimientos.store');

    // Actualizar seguimientos
    Route::put(
        'tutorias/seguimientos/{seguimiento}',
        [SeguimientoTutoriaController::class, 'update']
    )->name('tutorias.seguimientos.update');

    // Atención individual
    Route::resource('tutorias', TutoriaController::class);

    /*PRÉSTAMO DE EQUIPO TECNOLÓGICO*/

    // Buscar alumnos
    Route::get(
        'prestamos_equipos/buscar-alumnos',
        [PrestamoEquipoController::class, 'buscarAlumnos']
    )->name('prestamos_equipos.buscar_alumnos');

    // Materias por docente
    Route::get(
        'prestamos_equipos/materias-por-docente/{id}',
        [PrestamoEquipoController::class, 'materiasPorDocente']
    )->name('prestamos_equipos.materias_por_docente');

    // Inventario de equipos tecnológicos
    Route::resource(
        'equipos_tecnologicos',
        EquipoTecnologicoController::class
    )->parameters([
        'equipos_tecnologicos' => 'equipoTecnologico',
    ]);

    /*RESERVACIONES DE EQUIPOS*/

    Route::prefix('reservaciones-equipos')
        ->name('reservaciones_equipos.')
        ->group(function () {

            // Listado
            Route::get(
                '/',
                [ReservacionEquipoController::class, 'index']
            )->name('index');

            // Formulario de reservación
            Route::get(
                '/crear',
                [ReservacionEquipoController::class, 'create']
            )->name('create');

            // Buscar alumnos
            Route::get(
                '/buscar-alumnos',
                [ReservacionEquipoController::class, 'buscarAlumnos']
            )->name('buscar_alumnos');

            // Materias por semestre
            Route::get(
                '/materias-por-semestre',
                [ReservacionEquipoController::class, 'materiasPorSemestre']
            )->name('materias_por_semestre');

            // Calendario
            Route::get(
                '/calendario',
                [ReservacionEquipoController::class, 'calendario']
            )->name('calendario');

            // Guardar reservación
            Route::post(
                '/',
                [ReservacionEquipoController::class, 'store']
            )->name('store');

            // Aprobar reservación
            Route::patch(
                '/{reservacionEquipo}/aprobar',
                [ReservacionEquipoController::class, 'aprobar']
            )->name('aprobar');

            // Rechazar reservación
            Route::patch(
                '/{reservacionEquipo}/rechazar',
                [ReservacionEquipoController::class, 'rechazar']
            )->name('rechazar');

            // Cancelar reservación
            Route::patch(
                '/{reservacionEquipo}/cancelar',
                [ReservacionEquipoController::class, 'cancelar']
            )->name('cancelar');

            // Ver detalle
            Route::get(
                '/{reservacionEquipo}',
                [ReservacionEquipoController::class, 'show']
            )->name('show');
        });

    /*CICLOS ESCOLARES*/
    Route::resource(
        'ciclos-escolares',
        CicloEscolarController::class
    )->except(['show']);

    Route::patch(
        'ciclos-escolares/{id}/activar',
        [CicloEscolarController::class, 'activar']
    )->name('ciclos-escolares.activar');

// Administración de ciclos anuales
Route::resource(
    'ciclos-anuales',
    CicloAnualController::class
)->except(['show']);

Route::patch(
    'ciclos-anuales/{id}/activar',
    [CicloAnualController::class, 'activar']
)->name('ciclos-anuales.activar');

/*NOTIFICACIONES A DOCENTES*/
Route::get(
    '/notificaciones',
    [NotificacionDocenteController::class, 'index']
)->name('notificaciones.index');

Route::get(
    '/notificaciones/crear',
    [NotificacionDocenteController::class, 'create']
)->name('notificaciones.create');

Route::post(
    '/notificaciones',
    [NotificacionDocenteController::class, 'store']
)->name('notificaciones.store');

Route::get(
    '/notificaciones/{id}',
    [NotificacionDocenteController::class, 'show']
)->name('notificaciones.show');

    /*PRÉSTAMOS TRADICIONALES*/

    Route::resource(
        'prestamos_equipos',
        PrestamoEquipoController::class
    )->parameters([
        'prestamos_equipos' => 'prestamoEquipo',
    ]);

});
/*
|--------------------------------------------------------------------------
| RECURSOS DE HORARIOS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'autorizado'])->group(function () {
    Route::resource('horarios', HorarioController::class);
});

/* AUTENTICACIÓN */
require __DIR__ . '/auth.php';