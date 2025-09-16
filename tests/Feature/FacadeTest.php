<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Facades\HtmlToAsciidoc;
use UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocConverter;
use UbertechZa\HtmlToAsciidoc\HtmlConverter;

describe('HtmlToAsciidoc Facade', function () {
    
    it('can convert HTML using facade', function () {
        $html = '<h1>Test Title</h1><p>Test paragraph with <strong>bold</strong> text.</p>';
        
        $result = HtmlToAsciidoc::convert($html);
        
        expect($result)->toContain('= Test Title');
        expect($result)->toContain('Test paragraph with *bold* text.');
    });

    it('can set options using facade', function () {
        $result = HtmlToAsciidoc::setOptions(['hard_break' => true]);
        
        expect($result)->toBeInstanceOf(HtmlToAsciiDocConverter::class);
    });

    it('can get html converter using facade', function () {
        $htmlConverter = HtmlToAsciidoc::getHtmlConverter();
        
        expect($htmlConverter)->toBeInstanceOf(HtmlConverter::class);
    });

    it('can chain methods using facade', function () {
        $html = '<p>Test<br>content</p>';
        
        $result = HtmlToAsciidoc::setOptions(['hard_break' => true])
                                ->convert($html);
        
        expect($result)->toContain('Test');
        expect($result)->toContain('content');
    });

    it('converts complex HTML structure using facade', function () {
        $html = '
            <h1>Main Title</h1>
            <p>Introduction with <a href="https://example.com">link</a>.</p>
            <ul>
                <li>First item</li>
                <li>Second item</li>
            </ul>
            <blockquote>
                <p>This is a quote.</p>
            </blockquote>
        ';
        
        $result = HtmlToAsciidoc::convert($html);
        
        expect($result)->toContain('= Main Title');
        expect($result)->toContain('https://example.com[link]');
        expect($result)->toContain('* First item');
        expect($result)->toContain('* Second item');
        expect($result)->toContain('> This is a quote.');
    });

    it('handles empty input using facade', function () {
        expect(HtmlToAsciidoc::convert(''))->toBe('');
        expect(HtmlToAsciidoc::convert('   '))->toBe('');
    });

    it('handles various input types using facade', function () {
        expect(HtmlToAsciidoc::convert('<p>String</p>'))->toContain('String');
        expect(HtmlToAsciidoc::convert(123))->toBe('123');
        expect(HtmlToAsciidoc::convert(null))->toBe('');
    });

    it('facade resolves to same instance', function () {
        $instance1 = HtmlToAsciidoc::getFacadeRoot();
        $instance2 = HtmlToAsciidoc::getFacadeRoot();
        
        expect($instance1)->toBe($instance2);
        expect($instance1)->toBeInstanceOf(HtmlToAsciiDocConverter::class);
    });
});