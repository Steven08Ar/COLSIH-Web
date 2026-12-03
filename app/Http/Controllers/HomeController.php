<?php

namespace App\Http\Controllers;

use App\Support\Contenido;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $tour = Contenido::tour('colsih');

        return Inertia::render('Home', [
            'tour'        => $tour,
            'scenes'      => $tour['scenes'] ?? [],
            'noticias'    => Contenido::solo(
                Contenido::noticiasPublicadas()->take(3),
                ['id', 'titulo', 'slug', 'resumen', 'imagen', 'publicado_en', 'categoria']
            ),
            'testimonios' => Contenido::solo(
                Contenido::testimonios(),
                ['id', 'nombre', 'cargo', 'texto', 'imagen', 'foto_posicion', 'video_url', 'video_activo']
            ),
            'preguntas'   => Contenido::solo(Contenido::preguntas(), ['id', 'pregunta', 'respuesta']),
        ]);
    }
}
