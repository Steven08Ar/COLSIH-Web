<?php

namespace App\Http\Controllers;

use App\Support\Contenido;
use Inertia\Inertia;
use Inertia\Response;

class DeportesController extends Controller
{
    public function index(): Response
    {
        $noticiasDeportivas = Contenido::noticiasPublicadas()
            ->filter(fn ($n) => $n['es_deporte'] || $n['seccion'] === 'deportes')
            ->sortByDesc('created_at');

        return Inertia::render('Deportes', [
            'noticias'                => Contenido::solo(
                $noticiasDeportivas,
                ['id', 'titulo', 'slug', 'resumen', 'imagen', 'categoria', 'seccion', 'publicado_en']
            ),
            'torneoPartidos'          => Contenido::torneoPartidos(),
            'deportesBanners'         => Contenido::deportesBanners(),
            'cuadrangularesBloqueado' => Contenido::cuadrangularesBloqueados(),
        ]);
    }
}
