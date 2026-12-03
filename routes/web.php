<?php

use App\Http\Controllers\AdmisionesController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SuscripcionController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\NoticiasController;
use App\Http\Controllers\NosotrosController;
use App\Http\Controllers\OfertaAcademicaController;
use App\Http\Controllers\DeportesController;
use Illuminate\Support\Facades\Route;

// Fast handler para Chrome Devtools y requests automáticas del navegador
Route::get('/.well-known/{any}', fn() => response()->noContent())->where('any', '.*');

// Proxy de imágenes 360° reducidas a 4096px (límite de textura WebGL en móviles). Requiere la extensión GD de PHP.
Route::get('/tour360-proxy/{filename}', function (string $filename) {
    $url = 'https://media.colsih.edu.co/recorrido_360/' . rawurlencode($filename);

    // Solo se sirven las imágenes que usa el recorrido
    $permitidas = collect(\App\Support\Contenido::tour('colsih')['scenes'] ?? [])
        ->map(fn ($escena) => rawurldecode(basename($escena['imagen_path'])));
    abort_unless($permitidas->contains($filename), 404);

    $archivo = storage_path('app/tour360/' . md5($filename) . '.jpg');

    if (! is_file($archivo)) {
        try {
            if (! extension_loaded('gd')) {
                throw new \RuntimeException('La extensión GD de PHP no está instalada.');
            }

            ini_set('memory_limit', '512M');
            $original = \Illuminate\Support\Facades\Http::timeout(30)->get($url)->throw()->body();

            $imagen = (new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver()))->read($original);
            $imagen->scaleDown(width: 4096);

            \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($archivo));
            file_put_contents($archivo, $imagen->toJpeg(82)->toString(), LOCK_EX);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("tour360-proxy: no se pudo reducir {$filename}: {$e->getMessage()}");

            // Respaldo: la imagen original, sin guardarla ni dejarla en caché del navegador
            $respuesta = \Illuminate\Support\Facades\Http::timeout(30)->get($url);
            abort_unless($respuesta->successful(), 404);

            return response($respuesta->body(), 200, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'no-store']);
        }
    }

    return response()->file($archivo, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'public, max-age=86400']);
})->where('filename', '[^/]+');

// Home
Route::get('/', HomeController::class)->name('home');

// Nosotros
Route::prefix('nosotros')->name('nosotros.')->group(function () {
    Route::get('/', [NosotrosController::class, 'index'])->name('index');
    Route::get('/historia', [NosotrosController::class, 'historia'])->name('historia');
    Route::get('/mision-vision', [NosotrosController::class, 'misionVision'])->name('mision-vision');
    Route::get('/valores', [NosotrosController::class, 'valores'])->name('valores');
    Route::get('/equipo', [NosotrosController::class, 'equipo'])->name('equipo');
});

// Oferta académica
Route::prefix('oferta-academica')->name('oferta-academica.')->group(function () {
    Route::get('/', [OfertaAcademicaController::class, 'index'])->name('index');
    Route::get('/preescolar', [OfertaAcademicaController::class, 'preescolar'])->name('preescolar');
    Route::get('/primaria', [OfertaAcademicaController::class, 'primaria'])->name('primaria');
    Route::get('/bachillerato', [OfertaAcademicaController::class, 'bachillerato'])->name('bachillerato');
    Route::get('/sena', [OfertaAcademicaController::class, 'sena'])->name('sena');
});
Route::get('/oferta-academica', [OfertaAcademicaController::class, 'index'])->name('oferta-academica');

// Actividades (Deportes, Catequesis, MJS, MJC)
Route::prefix('actividades')->name('actividades.')->group(function () {
    Route::get('/deportes', [DeportesController::class, 'index'])->name('deportes');
    Route::get('/catequesis', function () {
        return inertia('Actividades/Catequesis');
    })->name('catequesis');
    Route::get('/mjs', function () {
        return inertia('Actividades/Mjs');
    })->name('mjs');
    Route::get('/mjc', function () {
        return inertia('Actividades/Mjc');
    })->name('mjc');
});

// Rutas directas
Route::get('/deportes', [DeportesController::class, 'index'])->name('deportes');
Route::get('/catequesis', function () {
    return inertia('Actividades/Catequesis');
})->name('catequesis');
Route::get('/mjs', function () {
    return inertia('Actividades/Mjs');
})->name('mjs');
Route::get('/mjc', function () {
    return inertia('Actividades/Mjc');
})->name('mjc');

// Admisiones
Route::get('/admisiones', AdmisionesController::class)->name('admisiones');

// Admitidos 2027
Route::get('/admitidos-2027', fn () => inertia('Admitidos'))->name('admitidos');

// Noticias
Route::prefix('noticias')->name('noticias.')->group(function () {
    Route::get('/', [NoticiasController::class, 'index'])->name('index');
    Route::get('/{noticia:slug}', [NoticiasController::class, 'show'])->name('show');
});

// Periódico Escolar Interactivo (Flipbook 3D)
Route::get('/periodico-escolar', function () {
    return inertia('Periodico/Index');
})->name('periodico.index');
Route::get('/periodico', function () {
    return redirect()->route('periodico.index');
});

// Recorrido virtual 360
Route::get('/recorrido-virtual/{slug?}', [TourController::class, 'show'])->name('tour.show');

// Contacto
Route::prefix('contacto')->name('contacto.')->group(function () {
    Route::get('/', [ContactoController::class, 'index'])->name('index');
    Route::post('/', [ContactoController::class, 'store'])->middleware('throttle:contacto')->name('store');
});

// Suscripción al boletín
Route::post('/suscripcion', [SuscripcionController::class, 'store'])->middleware('throttle:suscripcion')->name('suscripcion.store');
