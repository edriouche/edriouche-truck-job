<?php

use Illuminate\\Support\\Facades\\Route;

Route::get('/', function () {
    // Load the same recent gallery items for every homepage language.
    $galleryItems = \\App\\Models\\GalleryItem::latest()->take(6)->get();

    if (app()->getLocale() === 'en') {
        // Keep the stable English HTML view, but render the gallery through Blade
        // so database photos, captions, videos and admin controls remain dynamic.
        $html = file_get_contents(resource_path('views/welcome-en-fixed.blade.php'));
        $galleryHtml = view('partials.home-gallery', compact('galleryItems'))->render();
        $galleryMarker = '<!-- Gallery temporarily disabled on English homepage while fixing its Blade compilation error. -->';
        $html = str_replace($galleryMarker, $galleryHtml, $html);

        return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    return view('welcome', compact('galleryItems'));
});

Route::get('/canada-jobs', function () { return view('canada-jobs'); });

Route::get('/driver-guide', function () {
    return match (app()->getLocale()) {
        'en' => view('driver-guide-en'),
        'es' => view('driver-guide-es'),
        'fr' => view('driver-guide-fr'),
        default => view('driver-guide-ar'),
    };
});


Route::get('/jobs', function () { return view('jobs'); });
Route::get('/companies', function () {
    if (app()->getLocale() === 'en') {
        return view('companies-en');
    }
    return view('companies');
});
