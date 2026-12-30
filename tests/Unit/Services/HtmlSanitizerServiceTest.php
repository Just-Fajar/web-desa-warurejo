<?php

namespace Tests\Unit\Services;

use App\Services\HtmlSanitizerService;
use Tests\TestCase;

class HtmlSanitizerServiceTest extends TestCase
{
    protected HtmlSanitizerService $sanitizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sanitizer = app(HtmlSanitizerService::class);
    }

    /**
     * Test sanitizer removes script tags
     */
    public function test_sanitizer_removes_script_tags(): void
    {
        $html = '<p>Safe content</p><script>alert("xss")</script>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('<script>', $sanitized);
        $this->assertStringNotContainsString('alert', $sanitized);
        $this->assertStringContainsString('<p>Safe content</p>', $sanitized);
    }

    /**
     * Test sanitizer removes iframe tags
     */
    public function test_sanitizer_removes_iframe_tags(): void
    {
        $html = '<p>Content</p><iframe src="malicious.com"></iframe>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('<iframe>', $sanitized);
        $this->assertStringNotContainsString('malicious.com', $sanitized);
    }

    /**
     * Test sanitizer removes event handlers
     */
    public function test_sanitizer_removes_event_handlers(): void
    {
        $html = '<p onclick="alert(\"xss\")">Click me</p>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('onclick', $sanitized);
        $this->assertStringContainsString('Click me', $sanitized);
    }

    /**
     * Test sanitizer removes javascript protocol
     */
    public function test_sanitizer_removes_javascript_protocol(): void
    {
        $html = '<a href="javascript:alert(\"xss\")">Link</a>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('javascript:', $sanitized);
        $this->assertStringNotContainsString('alert', $sanitized);
        // Text masih ada setelah href dihapus
        $this->assertStringContainsString('Link', $sanitized);
    }

    /**
     * Test sanitizer preserves safe HTML
     */
    public function test_sanitizer_preserves_safe_html(): void
    {
        $html = '<p>Paragraph</p><strong>Bold</strong><em>Italic</em><ul><li>Item</li></ul>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringContainsString('<p>Paragraph</p>', $sanitized);
        $this->assertStringContainsString('<strong>Bold</strong>', $sanitized);
        $this->assertStringContainsString('<em>Italic</em>', $sanitized);
        $this->assertStringContainsString('<ul>', $sanitized);
        $this->assertStringContainsString('<li>Item</li>', $sanitized);
    }

    /**
     * Test sanitizer handles null input
     */
    public function test_sanitizer_handles_null_input(): void
    {
        $sanitized = $this->sanitizer->sanitize(null);

        $this->assertNull($sanitized);
    }

    /**
     * Test sanitizer handles empty string
     */
    public function test_sanitizer_handles_empty_string(): void
    {
        $sanitized = $this->sanitizer->sanitize('');

        $this->assertEquals('', $sanitized);
    }

    /**
     * Test sanitizer removes inline styles
     */
    public function test_sanitizer_removes_inline_styles(): void
    {
        $html = '<p style="color: red;">Styled text</p>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('style=', $sanitized);
        $this->assertStringContainsString('Styled text', $sanitized);
    }

    /**
     * Test sanitizer preserves links with safe protocols
     */
    public function test_sanitizer_preserves_safe_links(): void
    {
        $html = '<a href="https://example.com">Safe Link</a>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringContainsString('href="https://example.com"', $sanitized);
        $this->assertStringContainsString('Safe Link', $sanitized);
    }

    /**
     * Test sanitizer adds rel attributes to external links with target blank
     */
    public function test_sanitizer_adds_rel_to_external_links(): void
    {
        $html = '<a href="https://external.com" target="_blank">External</a>';
        $sanitized = $this->sanitizer->sanitize($html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $sanitized);
        $this->assertStringContainsString('target="_blank"', $sanitized);
    }

    /**
     * Test sanitizer with existing rel attribute in external links
     */
    public function test_sanitizer_with_existing_rel(): void
    {
        $html = '<a href="https://external.com" target="_blank" rel="nofollow">External</a>';
        $sanitized = $this->sanitizer->sanitize($html);
        $this->assertStringContainsString('rel="nofollow noopener noreferrer"', $sanitized);

        $html2 = '<a href="https://external.com" target="_blank" rel="noopener">External</a>';
        $sanitized2 = $this->sanitizer->sanitize($html2);
        $this->assertStringContainsString('rel="noopener noreferrer"', $sanitized2);
    }

    /**
     * Test sanitizer clean image tags
     */
    public function test_sanitizer_clean_image_tags(): void
    {
        $html = '<img src="image.jpg">';
        $sanitized = $this->sanitizer->sanitize($html);
        $this->assertStringContainsString('alt=""', $sanitized);
        $this->assertStringContainsString('loading="lazy"', $sanitized);

        $html2 = '<img src="image.jpg" alt="Description" loading="eager">';
        $sanitized2 = $this->sanitizer->sanitize($html2);
        $this->assertStringContainsString('alt="Description"', $sanitized2);
        $this->assertStringContainsString('loading="eager"', $sanitized2);
    }

    /**
     * Test sanitizeForPreview method
     */
    public function test_sanitize_for_preview(): void
    {
        // Empty/null
        $this->assertNull($this->sanitizer->sanitizeForPreview(null));
        $this->assertEquals('', $this->sanitizer->sanitizeForPreview(''));

        // HTML stripping
        $html = '<p>Hello <strong>World</strong>!</p>';
        $this->assertEquals('Hello World!', $this->sanitizer->sanitizeForPreview($html));

        // Length limit
        $htmlLong = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.';
        $preview = $this->sanitizer->sanitizeForPreview($htmlLong, 20);
        $this->assertEquals('Lorem ipsum dolor si...', $preview);
    }

    /**
     * Test isDangerous method
     */
    public function test_is_dangerous(): void
    {
        // Empty/null
        $this->assertFalse($this->sanitizer->isDangerous(null));
        $this->assertFalse($this->sanitizer->isDangerous(''));

        // Safe
        $this->assertFalse($this->sanitizer->isDangerous('<p>Safe content</p>'));

        // Dangerous script
        $this->assertTrue($this->sanitizer->isDangerous('<script>alert(1)</script>'));

        // Dangerous event handler
        $this->assertTrue($this->sanitizer->isDangerous('<p onclick="alert(1)">Click</p>'));

        // Dangerous javascript protocol
        $this->assertTrue($this->sanitizer->isDangerous('<a href="javascript:alert(1)">Link</a>'));

        // Dangerous iframe
        $this->assertTrue($this->sanitizer->isDangerous('<iframe></iframe>'));
    }

    public function test_sanitizer_removes_unquoted_event_handlers(): void
    {
        $html = '<img src=x onerror=alert(1)>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('onerror', $sanitized);
        $this->assertStringNotContainsString('alert(1)', $sanitized);
    }

    public function test_sanitizer_removes_nested_script_tags(): void
    {
        $html = '<p>Aman</p><scr<script>ipt>alert(1)</scr</script>ipt>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('<script', strtolower($sanitized));
        $this->assertStringContainsString('<p>Aman</p>', $sanitized);
    }

    public function test_sanitizer_removes_entity_encoded_javascript_protocol(): void
    {
        $html = '<a href="java&#x73;cript:alert(1)">Klik</a>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('href=', $sanitized);
        $this->assertStringNotContainsString('javascript:', strtolower($sanitized));
        $this->assertStringContainsString('Klik', $sanitized);
    }

    public function test_sanitizer_removes_data_uri(): void
    {
        $html = '<a href="data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==">Unduh</a>'
            .'<img src="data:image/svg+xml,<svg onload=alert(1)>">';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringNotContainsString('data:', strtolower($sanitized));
        $this->assertStringNotContainsString('onload', strtolower($sanitized));
        $this->assertStringContainsString('Unduh', $sanitized);
    }

    public function test_sanitizer_preserves_rich_text_tags_and_utf8(): void
    {
        $html = '<h1>Judul</h1><h3>Subjudul</h3>'
            .'<blockquote>Kutipan Desa Warurejo — “Aman”</blockquote>'
            .'<pre><code>echo 1;</code></pre>'
            .'<table><thead><tr><th colspan="2">Kolom</th></tr></thead>'
            .'<tbody><tr><td rowspan="1">Isi</td></tr></tbody></table>'
            .'<s>Coret</s>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringContainsString('<h1>Judul</h1>', $sanitized);
        $this->assertStringContainsString('<h3>Subjudul</h3>', $sanitized);
        $this->assertStringContainsString('<blockquote>Kutipan Desa Warurejo — “Aman”</blockquote>', $sanitized);
        $this->assertStringContainsString('<pre><code>echo 1;</code></pre>', $sanitized);
        $this->assertStringContainsString('<th colspan="2">Kolom</th>', $sanitized);
        $this->assertStringContainsString('<td rowspan="1">Isi</td>', $sanitized);
        $this->assertStringContainsString('<s>Coret</s>', $sanitized);
    }

    public function test_sanitizer_closes_malformed_tags_and_strips_obsolete_strike(): void
    {
        $html = '<p><strong>Teks tidak ditutup<strike>usang</strike>';

        $sanitized = $this->sanitizer->sanitize($html);

        $this->assertStringContainsString('</strong>', $sanitized);
        $this->assertStringContainsString('</p>', $sanitized);
        $this->assertStringNotContainsString('<strike>', $sanitized);
        $this->assertStringContainsString('usang', $sanitized);
    }
}
