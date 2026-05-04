<?php

use Awcodes\Curator\Models\Media;

if (!function_exists('getMediaUrl')) {
    function getMediaUrl($id)
    {
        if (!$id) return null;

        $media = Media::find($id);

        return $media ? asset('storage/' . $media->path) : null;
    }
}

if (!function_exists('sanitize_html')) {
    /**
     * Strip dangerous constructs from CMS-authored HTML.
     * Removes script/style/iframe tags, on* event attributes, and javascript: hrefs.
     * Install mews/purifier for production-grade allowlist-based sanitization.
     */
    function sanitize_html(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        // Remove script, style, iframe, object, embed, form elements entirely
        $html = preg_replace(
            '#<(script|style|iframe|object|embed|form|base|link|meta)\b[^>]*>.*?</\1>#is',
            '',
            $html
        );
        $html = preg_replace(
            '#<(script|style|iframe|object|embed|form|base|link|meta)\b[^>]*/?\s*>#is',
            '',
            $html
        );

        // Strip on* event handler attributes (onclick, onload, onerror, etc.)
        $html = preg_replace('/\s+on\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]*)/i', '', $html);

        // Replace javascript: and data: URIs in href/src/action
        $html = preg_replace('/\b(href|src|action)\s*=\s*(["\'])\s*(javascript|data|vbscript):[^"\']*\2/i', '$1=$2#$2', $html);

        return $html;
    }
}
