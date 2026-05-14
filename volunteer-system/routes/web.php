<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

Route::get('{any}', function () {
    $path = public_path('index.html');
    if (!File::exists($path)) {
        return "React Frontend is not built yet. Run 'npm run build' and copy 'dist' files to the Laravel 'public' directory.";
    }
    return File::get($path);
})->where('any', '^(?!api).*$');