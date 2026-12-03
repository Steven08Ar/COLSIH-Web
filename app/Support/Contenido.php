<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Contenido del sitio, leído de los archivos JSON en resources/content/.
 * Para publicar o cambiar algo se editan esos archivos (ver docs/publicar-contenido.md).
 */
class Contenido
{
    /** Noticias visibles en listados: activas y con fecha de publicación ya cumplida. */
    public static function noticiasPublicadas(): Collection
    {
        return self::noticiasActivas()
            ->filter(fn (array $n) => $n['publicado_en'] !== null && Carbon::parse($n['publicado_en'])->lte(now()))
            ->values();
    }

    /** Noticias activas (aunque su fecha sea futura), de la más reciente a la más antigua. */
    public static function noticiasActivas(): Collection
    {
        return self::leer('noticias')
            ->where('activo', true)
            ->map(function (array $n) {
                $n['publicado_en'] = self::fecha($n['publicado_en'] ?? null);
                $n['created_at'] = self::fecha($n['created_at'] ?? null) ?? $n['publicado_en'];

                return $n;
            })
            ->sortByDesc('publicado_en')
            ->values();
    }

    public static function testimonios(): Collection
    {
        return self::activosOrdenados('testimonios');
    }

    public static function preguntas(): Collection
    {
        return self::activosOrdenados('preguntas_frecuentes');
    }

    /** Equipo activo, ordenado por "orden" y luego por nombre (sin distinguir tildes). */
    public static function equipo(): Collection
    {
        return self::leer('equipo_members')
            ->where('activo', true)
            ->sortBy([
                fn (array $a, array $b) => $a['orden'] <=> $b['orden'],
                fn (array $a, array $b) => strcmp(Str::lower(Str::ascii($a['nombre'])), Str::lower(Str::ascii($b['nombre']))),
            ])
            ->values();
    }

    /** Recorrido virtual con sus escenas y puntos, o null si no existe. */
    public static function tour(string $slug): ?array
    {
        $tour = self::leer('tours')->firstWhere('slug', $slug);

        if (! $tour) {
            return null;
        }

        $puntos = self::leer('hotspots')->groupBy('scene_id');

        $tour['scenes'] = self::leer('scenes')
            ->where('tour_id', $tour['id'])
            ->sortBy([['orden', 'asc'], ['id', 'asc']])
            ->map(function (array $escena) use ($puntos) {
                $escena['imagen_url'] = self::url($escena['imagen_path'] ?? null);
                $escena['thumbnail_url'] = self::url($escena['thumbnail_path'] ?? null);
                $escena['hotspots'] = $puntos->get($escena['id'], collect())->values()->all();

                return $escena;
            })
            ->values()
            ->all();

        return $tour;
    }

    public static function deportesBanners(): Collection
    {
        return self::leer('deportes_carrusel')->where('activo', true)->sortBy('orden')->values();
    }

    /** Partidos del cuadrangular, sin la fila especial de configuración. */
    public static function torneoPartidos(): Collection
    {
        return self::leer('torneo_partidos')->where('fase', '!=', 'config')->sortBy('id')->values();
    }

    public static function cuadrangularesBloqueados(): bool
    {
        return (self::leer('torneo_partidos')->firstWhere('fase', 'config')['estado'] ?? null) === 'bloqueado';
    }

    /** Devuelve solo las claves indicadas de cada elemento. */
    public static function solo(Collection $filas, array $claves): Collection
    {
        return $filas->map(fn (array $fila) => Arr::only($fila, $claves))->values();
    }

    private static function activosOrdenados(string $nombre): Collection
    {
        return self::leer($nombre)->where('activo', true)->sortBy([['orden', 'asc'], ['id', 'asc']])->values();
    }

    /** Un JSON mal escrito lanza una excepción: es preferible a publicar la página vacía. */
    private static function leer(string $nombre): Collection
    {
        $ruta = resource_path("content/{$nombre}.json");

        return collect(json_decode(file_get_contents($ruta), true, 512, JSON_THROW_ON_ERROR));
    }

    private static function fecha(?string $valor): ?string
    {
        return $valor ? Carbon::parse($valor, config('app.timezone'))->toJSON() : null;
    }

    private static function url(?string $ruta): string
    {
        if (empty($ruta)) {
            return '';
        }

        return Str::startsWith($ruta, ['http://', 'https://']) ? $ruta : asset(ltrim($ruta, '/'));
    }
}
