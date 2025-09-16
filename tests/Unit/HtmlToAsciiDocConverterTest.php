<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocConverter;
use UbertechZa\HtmlToAsciidoc\HtmlConverter;

it('implements the Converter interface', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    expect($converter)->toBeInstanceOf(\UbertechZa\HtmlToAsciidoc\Contracts\Converter::class);
});

it('can be instantiated with options', function () {
    $options = ['header_style' => 'setext', 'hard_break' => true];
    $converter = new HtmlToAsciiDocConverter($options);
    
    expect($converter)->toBeInstanceOf(HtmlToAsciiDocConverter::class);
    expect($converter->getHtmlConverter())->toBeInstanceOf(HtmlConverter::class);
});

it('converts HTML to AsciiDoc', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    $html = '<h1>Test Title</h1><p>Test paragraph with <strong>bold</strong> text.</p>';
    $result = $converter->convert($html);
    
    expect($result)->toContain('= Test Title');
    expect($result)->toContain('Test paragraph with *bold* text.');
});

it('handles string input', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    $result = $converter->convert('<p>String input</p>');
    
    expect($result)->toContain('String input');
});

it('handles non-string input by casting to string', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    $result = $converter->convert(123);
    
    expect($result)->toBe('123');
});

it('returns empty string for empty input', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    expect($converter->convert(''))->toBe('');
    expect($converter->convert('   '))->toBe('');
    expect($converter->convert(null))->toBe('');
});

it('can set options after instantiation', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    $result = $converter->setOptions(['hard_break' => true]);
    
    expect($result)->toBe($converter); // Should return self for chaining
    expect($converter->getHtmlConverter()->getConfig()->getOption('hard_break'))->toBe(true);
});

it('provides access to the underlying HtmlConverter', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    $htmlConverter = $converter->getHtmlConverter();
    
    expect($htmlConverter)->toBeInstanceOf(HtmlConverter::class);
});

it('can be used with method chaining', function () {
    $converter = new HtmlToAsciiDocConverter();
    
    $result = $converter
        ->setOptions(['hard_break' => true])
        ->convert('<p>Test<br>content</p>');
    
    expect($result)->toContain('Test');
    expect($result)->toContain('content');
});

it('passes options to the underlying HtmlConverter', function () {
    $options = [
        'header_style' => 'setext',
        'hard_break' => true,
        'remove_nodes' => 'script style'
    ];
    
    $converter = new HtmlToAsciiDocConverter($options);
    $htmlConverter = $converter->getHtmlConverter();
    
    expect($htmlConverter->getConfig()->getOption('header_style'))->toBe('setext');
    expect($htmlConverter->getConfig()->getOption('hard_break'))->toBe(true);
    expect($htmlConverter->getConfig()->getOption('remove_nodes'))->toBe('script style');
});