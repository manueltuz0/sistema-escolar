<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class PruebaCorreoController extends Controller
{
    public function enviar()
    {
        Mail::raw('Esta es una prueba de envío desde el Sistema Escolar COBAY.', function ($message) {
            $message->to('I22070102@valladolid.tecnm.mx')
                ->subject('Prueba de correo - Sistema Escolar');
        });

        return 'Correo de prueba enviado correctamente.';
    }
}