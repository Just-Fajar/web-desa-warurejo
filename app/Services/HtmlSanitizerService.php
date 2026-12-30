<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use Mews\Purifier\Facades\Purifier;

class HtmlSanitizerService
{
    /**
     * Sanitize HTML content menggunakan HTMLPurifier (profil rich_text) untuk mencegah XSS.
     * - Menghapus tag & atribut berbahaya (script, iframe, event handler quoted/unquoted, style)
     * - Memvalidasi skema URI secara ketat (http, https, mailto) termasuk bypass entity-encoded
     * - Melengkapi rel="noopener noreferrer" pada <a target="_blank">
     * - Melengkapi alt="" dan loading="lazy" pada <img> bila belum ada
     *
     * @param  string|null  $html  - content dari TinyMCE/rich text editor
     * @return string|null - clean HTML yang aman disimpan ke database
     */
    public function sanitize(?string $html): ?string
    {
        if (empty($html)) {
            return $html;
        }

        $cleanHtml = (string) Purifier::clean($html, 'rich_text');

        return $this->normalizeLinksAndImages($cleanHtml);
    }

    /**
     * Pasca-proses DOM untuk menegakkan atribut keamanan tautan dan aksesibilitas gambar.
     */
    private function normalizeLinksAndImages(string $html): string
    {
        if ($html === '' || (stripos($html, '<a') === false && stripos($html, '<img') === false)) {
            return $html;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousUseErrors = libxml_use_internal_errors(true);

        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div>'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);

        foreach ($dom->getElementsByTagName('a') as $link) {
            if (! $link instanceof DOMElement || strtolower($link->getAttribute('target')) !== '_blank') {
                continue;
            }

            $relTokens = preg_split('/\s+/', trim($link->getAttribute('rel')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $otherTokens = [];
            $seen = [];

            foreach ($relTokens as $token) {
                $lower = strtolower($token);
                if (in_array($lower, ['noopener', 'noreferrer'], true) || isset($seen[$lower])) {
                    continue;
                }
                $seen[$lower] = true;
                $otherTokens[] = $token;
            }

            $link->setAttribute('rel', implode(' ', [...$otherTokens, 'noopener', 'noreferrer']));
        }

        foreach ($dom->getElementsByTagName('img') as $img) {
            if (! $img instanceof DOMElement) {
                continue;
            }

            if (! $img->hasAttribute('alt')) {
                $img->setAttribute('alt', '');
            }

            if (! $img->hasAttribute('loading')) {
                $img->setAttribute('loading', 'lazy');
            }
        }

        $wrapper = null;
        foreach ($dom->childNodes as $node) {
            if ($node instanceof DOMElement) {
                $wrapper = $node;
                break;
            }
        }

        if (! $wrapper) {
            return $html;
        }

        $output = '';
        foreach ($wrapper->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    /**
     * Sanitize untuk preview/excerpt yang lebih ketat
     * - Strip semua HTML tags (jadi plain text)
     * - Decode HTML entities (&nbsp; jadi spasi, dll)
     * - Limit panjang karakter untuk preview
     * Berguna untuk meta description atau card preview
     *
     * @param  int  $length  - max karakter (default: 200)
     * @return string|null - plain text untuk preview
     */
    public function sanitizeForPreview(?string $html, int $length = 200): ?string
    {
        if (empty($html)) {
            return $html;
        }

        // Strip all tags
        $text = strip_tags($html);

        // Decode HTML entities
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

        // Trim and limit length
        $text = trim($text);
        if (mb_strlen($text) > $length) {
            $text = mb_substr($text, 0, $length).'...';
        }

        return $text;
    }

    /**
     * Check apakah HTML mengandung content berbahaya
     * Cek keberadaan: script, event handlers, javascript:, iframe
     * Berguna untuk additional validation sebelum save
     *
     * @return bool - true jika berbahaya, false jika aman
     */
    public function isDangerous(?string $html): bool
    {
        if (empty($html)) {
            return false;
        }

        // Check for script tags
        if (preg_match('/<script\b[^>]*>/i', $html)) {
            return true;
        }

        // Check for event handlers
        if (preg_match('/\son\w+\s*=/i', $html)) {
            return true;
        }

        // Check for javascript: protocol
        if (preg_match('/javascript:/i', $html)) {
            return true;
        }

        // Check for iframe
        if (preg_match('/<iframe\b[^>]*>/i', $html)) {
            return true;
        }

        return false;
    }
}
