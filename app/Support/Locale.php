<?php

namespace App\Support;

use Illuminate\Support\Facades\Request;

class Locale
{
    public static function switchUrl(string $locale): string
    {
        $path = Request::path();

        // Remove Arabic prefix if exists
        if ($path === 'ar') {
            $path = '';
        } elseif (str_starts_with($path, 'ar/')) {
            $path = substr($path, 3);
        }

        return $locale === 'ar'
            ? url('ar/' . ltrim($path, '/'))
            : url($path);
    }
}
