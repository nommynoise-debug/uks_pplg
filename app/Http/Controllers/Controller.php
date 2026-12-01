<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    
    protected function captureReturnUrl(Request $request, string $fallback, array $excludePaths = []): string
    {
        $candidate = $request->input('return_to') ?: url()->previous();

        return $this->sanitizeInternalUrl($candidate, $fallback, $excludePaths);
    }

 
    protected function redirectToOrigin(
        Request $request,
        string $fallback,
        string $message,
        array $excludePaths = [],
        bool $usePreviousIfEmpty = false
    ): RedirectResponse {
        $candidate = $request->input('return_to');
        if (!$candidate && $usePreviousIfEmpty) {
            $candidate = url()->previous();
        }

        $target = $this->sanitizeInternalUrl($candidate, $fallback, $excludePaths);

        return redirect()->to($target)->with('success', $message);
    }

    private function sanitizeInternalUrl(?string $candidate, string $fallback, array $excludePaths = []): string
    {
        if (!$candidate) {
            return $fallback;
        }

        $appBase = rtrim(url('/'), '/');
        if (str_starts_with($candidate, '/')) {
            $candidate = $appBase . $candidate;
        }

        if (!str_starts_with($candidate, $appBase)) {
            return $fallback;
        }

        $path = parse_url($candidate, PHP_URL_PATH) ?: '/';
        $currentPath = parse_url(request()->fullUrl(), PHP_URL_PATH) ?: '/';

        if ($path === $currentPath || str_ends_with($path, '/create') || str_ends_with($path, '/edit') || str_contains($path, '/export/') || $path === '/login') {
            return $fallback;
        }

        foreach ($excludePaths as $excluded) {
            if ($excluded && $path === $excluded) {
                return $fallback;
            }
        }

        return $candidate;
    }
}
