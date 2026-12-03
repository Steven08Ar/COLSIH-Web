<?php

namespace App\Http\Controllers;

use App\Support\Contenido;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Inertia\Inertia;
use Inertia\Response;

class NoticiasController extends Controller
{
    private const POR_PAGINA = 9;

    public function index(Request $request): Response
    {
        $categoria = $request->get('categoria');
        $seccion   = $request->get('seccion');
        $deportes  = $categoria === 'deportes' || $seccion === 'deportes';

        $filtradas = Contenido::noticiasPublicadas()
            ->when($deportes, fn ($c) => $c->filter(fn ($n) => $n['es_deporte'] || $n['seccion'] === 'deportes'))
            ->when($categoria && $categoria !== 'deportes', fn ($c) => $c->where('categoria', $categoria))
            ->when($seccion && $seccion !== 'deportes', fn ($c) => $c->where('seccion', $seccion));

        $pagina = LengthAwarePaginator::resolveCurrentPage();

        $noticias = new LengthAwarePaginator(
            Contenido::solo(
                $filtradas->forPage($pagina, self::POR_PAGINA),
                ['id', 'titulo', 'slug', 'resumen', 'imagen', 'publicado_en', 'categoria', 'seccion', 'es_deporte']
            ),
            $filtradas->count(),
            self::POR_PAGINA,
            $pagina,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        return Inertia::render('Noticias/Index', [
            'noticias'          => $noticias,
            'categoriaActual'   => $categoria,
            'seccionActual'     => $seccion,
        ]);
    }

    public function show(string $noticia): Response
    {
        $actual = Contenido::noticiasActivas()->firstWhere('slug', $noticia);

        abort_unless($actual, 404);

        $relacionadas = Contenido::noticiasPublicadas()
            ->where('id', '!=', $actual['id'])
            ->where('categoria', $actual['categoria'])
            ->take(3);

        return Inertia::render('Noticias/Show', [
            'noticia'      => $actual,
            'relacionadas' => Contenido::solo($relacionadas, ['id', 'titulo', 'slug', 'resumen', 'imagen', 'publicado_en']),
        ]);
    }
}
