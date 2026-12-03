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

// Proxy de imágenes 360° redimensionadas para compatibilidad con iOS (límite WebGL 4096px)
Route::get('/tour360-proxy/{filename}', function (string $filename) {
    $r2Url = 'https://media.colsih.edu.co/recorrido_360/' . rawurlencode($filename);

    $cacheKey = 'tour360_ios_' . md5($filename);
    $cached = cache()->get($cacheKey);

    if (!$cached) {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(15)->get($r2Url);
            if (!$response->successful()) abort(404);
            $imageData = $response->body();

            // Redimensionar a máximo 4096px de ancho (límite de textura WebGL en iOS)
            $manager = new \Intervention\Image\ImageManager(
                new \Intervention\Image\Drivers\Gd\Driver()
            );
            $img = $manager->read($imageData);
            if ($img->width() > 4096) {
                $img->scaleDown(width: 4096);
            }
            $cached = $img->toJpeg(88)->toString();
            cache()->put($cacheKey, $cached, now()->addHours(24));
        } catch (\Throwable $e) {
            // Si falla el resize, devolver imagen original
            $response = \Illuminate\Support\Facades\Http::timeout(15)->get($r2Url);
            if (!$response->successful()) abort(404);
            $cached = $response->body();
        }
    }

    return response($cached, 200, [
        'Content-Type'  => 'image/jpeg',
        'Cache-Control' => 'public, max-age=86400',
        'Access-Control-Allow-Origin' => '*',
    ]);
})->where('filename', '.+');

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
