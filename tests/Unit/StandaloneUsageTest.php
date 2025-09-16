<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\HtmlConverter;
use UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocConverter;

describe('Standalone Usage (without Laravel)', function () {
    
    it('can use HtmlConverter directly without Laravel', function () {
        $converter = new HtmlConverter();
        $result = $converter->convert('<h1>Standalone Test</h1><p>Works without Laravel!</p>');
        
        expect($result)->toContain('= Standalone Test');
        expect($result)->toContain('Works without Laravel!');
    });

    it('can use HtmlToAsciiDocConverter without Laravel', function () {
        $converter = new HtmlToAsciiDocConverter();
        $result = $converter->convert('<strong>Bold text</strong> and <em>italic text</em>');
        
        expect($result)->toContain('*Bold text*');
        expect($result)->toContain('_italic text_');
    });

    it('can configure converter options without Laravel', function () {
        $converter = new HtmlConverter(['hard_break' => true]);
        $result = $converter->convert('<p>Line 1<br>Line 2</p>');
        
        expect($result)->toContain('Line 1');
        expect($result)->toContain('Line 2');
    });

    it('can chain methods without Laravel', function () {
        $converter = new HtmlToAsciiDocConverter();
        $result = $converter->setOptions(['list_item_style' => '*'])
                           ->convert('<ul><li>Item 1</li><li>Item 2</li></ul>');
        
        expect($result)->toContain('* Item 1');
        expect($result)->toContain('* Item 2');
    });

    it('handles complex HTML without Laravel dependencies', function () {
        $converter = new HtmlConverter();
        $html = '
            <article>
                <h2>Article Title</h2>
                <p>Introduction with <a href="https://example.com">link</a>.</p>
                <blockquote>
                    <p>Important quote here.</p>
                </blockquote>
                <pre>
                    <code>echo "Code block";</code>
                </pre>
            </article>
        ';
        
        $result = $converter->convert($html);
        
        expect($result)->toContain('== Article Title');
        expect($result)->toContain('https://example.com[link]');
        expect($result)->toContain('> Important quote here.');
        expect($result)->toContain('----');
        expect($result)->toContain('echo "Code block";');
    });
});