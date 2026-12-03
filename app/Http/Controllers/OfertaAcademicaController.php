<?php

namespace App\Http\Controllers;

use App\Support\Contenido;
use Inertia\Inertia;
use Inertia\Response;

class OfertaAcademicaController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('OfertaAcademica');
    }

    public function preescolar(): Response
    {
        $noticias = Contenido::solo(
            Contenido::noticiasActivas()->where('categoria', 'preescolar')->take(6),
            ['id', 'titulo', 'slug', 'resumen', 'imagen', 'categoria', 'publicado_en']
        );

        $nombresPreescolar = [
            'Daniela Villamizar Villamizar',
            'Lady Diana Osorio Fonseca',
            'Paula Lorena Cuadros Ballesteros',
            'Diana Soidé Villamizar Bautista',
        ];

        $docentesPreescolar = Contenido::solo(
            Contenido::equipo()
                ->whereIn('nombre', $nombresPreescolar)
                ->sortBy(fn ($m) => array_search($m['nombre'], $nombresPreescolar)),
            ['id', 'nombre', 'cargo', 'foto', 'foto_posicion', 'foto_posicion_x', 'foto_posicion_y', 'foto_zoom']
        );

        return Inertia::render('OfertaAcademica/Preescolar', [
            'noticias'           => $noticias,
            'docentesPreescolar' => $docentesPreescolar,
        ]);
    }

    public function primaria(): Response
    {
        return Inertia::render('OfertaAcademica/Primaria');
    }

    public function bachillerato(): Response
    {
        return Inertia::render('OfertaAcademica/Bachillerato');
    }

    public function sena(): Response
    {
        return Inertia::render('OfertaAcademica/Sena');
    }
}
