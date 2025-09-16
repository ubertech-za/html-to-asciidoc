<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Converter\HeaderConverter;
use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\Element;

function createHeaderElement(string $tag, string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><{$tag}>{$content}</{$tag}></body></html>");
    $element = $dom->getElementsByTagName($tag)->item(0);
    return new Element($element);
}

it('converts h1 elements to asciidoc headers', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h1', 'Main Title');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("= Main Title\n\n");
});

it('converts h2 elements to asciidoc headers', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h2', 'Sub Title');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("== Sub Title\n\n");
});

it('converts h3 elements to asciidoc headers', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h3', 'Section Title');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("=== Section Title\n\n");
});

it('converts h4 elements to asciidoc headers', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h4', 'Subsection Title');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("==== Subsection Title\n\n");
});

it('converts h5 elements to asciidoc headers', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h5', 'Sub-subsection Title');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("===== Sub-subsection Title\n\n");
});

it('converts h6 elements to asciidoc headers', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h6', 'Lowest Level Title');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("====== Lowest Level Title\n\n");
});

it('handles empty header content', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h1', '');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("\n");
});

it('handles headers with whitespace', function () {
    $converter = new HeaderConverter();
    $element = createHeaderElement('h2', '  Padded Title  ');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("==   Padded Title  \n\n");
});

it('supports all header tags', function () {
    $converter = new HeaderConverter();
    $supportedTags = $converter->getSupportedTags();
    
    expect($supportedTags)->toBe(['h1', 'h2', 'h3', 'h4', 'h5', 'h6']);
});

it('can be configured', function () {
    $converter = new HeaderConverter();
    $config = new Configuration(['test_option' => 'value']);
    
    $converter->setConfig($config);
    
    // Access protected config property via reflection for testing
    $reflection = new ReflectionClass($converter);
    $configProperty = $reflection->getProperty('config');
    $configProperty->setAccessible(true);
    
    expect($configProperty->getValue($converter))->toBe($config);
});