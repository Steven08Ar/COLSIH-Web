<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ContactoController extends Controller
{
    // El formulario envía el mensaje por WhatsApp desde el navegador
    public function index(): Response
    {
        return Inertia::render('Contacto');
    }
}
