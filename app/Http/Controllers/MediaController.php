<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function show(string $path): BinaryFileResponse
    {
        $cleanPath = ltrim(str_replace('..', '', $path), '/');

        abort_unless(Storage::disk('public')->exists($cleanPath), 404);

        return response()->file(Storage::disk('public')->path($cleanPath));
    }
}
