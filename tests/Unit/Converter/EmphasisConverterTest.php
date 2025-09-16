<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Converter\EmphasisConverter;
use UbertechZa\HtmlToAsciidoc\Element;

function createEmphasisElement(string $tag, string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><{$tag}>{$content}</{$tag}></body></html>");
    $element = $dom->getElementsByTagName($tag)->item(0);
    return new Element($element);
}

it('converts em elements to italic markup', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('em', 'emphasized text');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('_emphasized text_');
});

it('converts i elements to italic markup', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('i', 'italic text');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('_italic text_');
});

it('converts strong elements to bold markup', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('strong', 'strong text');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('*strong text*');
});

it('converts b elements to bold markup', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('b', 'bold text');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('*bold text*');
});

it('handles empty content', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('strong', '');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('');
});

it('handles whitespace-only content', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('em', '   ');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('');
});

it('preserves content with leading/trailing spaces', function () {
    $converter = new EmphasisConverter();
    $element = createEmphasisElement('strong', ' text with spaces ');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('* text with spaces *');
});

it('supports all emphasis tags', function () {
    $converter = new EmphasisConverter();
    $supportedTags = $converter->getSupportedTags();
    
    expect($supportedTags)->toBe(['em', 'i', 'strong', 'b']);
});

it('handles unknown tags by returning content as-is', function () {
    // Create a mock element with an unsupported tag
    $mockElement = new class implements \UbertechZa\HtmlToAsciidoc\ElementInterface {
        public function getTagName(): string { return 'unknown'; }
        public function getValue(): string { return 'test content'; }
        public function hasChildren(): bool { return false; }
        public function getChildren(): array { return []; }
        public function isDescendantOf(array $tagNames): bool { return false; }
        public function setFinalAsciidoc(string $asciidoc): void {}
        public function getAttribute(string $name): ?string { return null; }
        public function getAllAttributes(): array { return []; }
    };
    
    $converter = new EmphasisConverter();
    $result = $converter->convert($mockElement);
    
    expect($result)->toBe('test content');
});