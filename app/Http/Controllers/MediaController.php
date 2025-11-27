<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function show(string $path)
    {
        $normalizedPath = Str::of($path)
            ->replace('..', '')
            ->ltrim('/')
            ->value();

        if (Storage::disk('public')->exists($normalizedPath)) {
            return Storage::disk('public')->response($normalizedPath);
        }

        $fallback = public_path('assets/img/default-150x150.png');
        if (is_file($fallback)) {
            return Response::file($fallback);
        }

        abort(404);
    }
}

