<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Element;

function createDOMElement(string $html): DOMElement
{
    $dom = new DOMDocument();
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    return $dom->getElementsByTagName('*')->item(0);
}

function createTextNode(string $text): DOMText
{
    $dom = new DOMDocument();
    return $dom->createTextNode($text);
}

it('can get tag name', function () {
    $domElement = createDOMElement('<p>Test</p>');
    $element = new Element($domElement);
    
    expect($element->getTagName())->toBe('p');
});

it('returns lowercase tag names', function () {
    $domElement = createDOMElement('<DIV>Test</DIV>');
    $element = new Element($domElement);
    
    expect($element->getTagName())->toBe('div');
});

it('can get node value', function () {
    $domElement = createDOMElement('<p>Hello World</p>');
    $element = new Element($domElement);
    
    expect($element->getValue())->toBe('Hello World');
});

it('handles empty node value', function () {
    $domElement = createDOMElement('<p></p>');
    $element = new Element($domElement);
    
    expect($element->getValue())->toBe('');
});

it('handles text nodes', function () {
    $textNode = createTextNode('Plain text');
    $element = new Element($textNode);
    
    expect($element->getValue())->toBe('Plain text');
    expect($element->getTagName())->toBe('#text');
});

it('can check if element has children', function () {
    $domWithChildren = createDOMElement('<div><p>Child</p></div>');
    $elementWithChildren = new Element($domWithChildren);
    
    $domWithoutChildren = createDOMElement('<p>No children</p>');
    $elementWithoutChildren = new Element($domWithoutChildren);
    
    expect($elementWithChildren->hasChildren())->toBeTrue();
    expect($elementWithoutChildren->hasChildren())->toBeFalse();
});

it('can get children elements', function () {
    $domElement = createDOMElement('<div><p>Para 1</p><p>Para 2</p></div>');
    $element = new Element($domElement);
    
    $children = $element->getChildren();
    
    expect($children)->toHaveCount(2);
    expect($children[0])->toBeInstanceOf(Element::class);
    expect($children[1])->toBeInstanceOf(Element::class);
});

it('returns empty array when no children', function () {
    $domElement = createDOMElement('<p>No children</p>');
    $element = new Element($domElement);
    
    expect($element->getChildren())->toBe([]);
});

it('can check if element is descendant of specific tags', function () {
    $dom = new DOMDocument();
    $dom->loadHTML('<html><body><div><p><strong>Text</strong></p></div></body></html>');
    
    $strongElement = $dom->getElementsByTagName('strong')->item(0);
    $element = new Element($strongElement);
    
    expect($element->isDescendantOf(['p']))->toBeTrue();
    expect($element->isDescendantOf(['div']))->toBeTrue();
    expect($element->isDescendantOf(['body']))->toBeTrue();
    expect($element->isDescendantOf(['span']))->toBeFalse();
    expect($element->isDescendantOf(['p', 'span']))->toBeTrue(); // Should match 'p'
});

it('can get attributes from DOM elements', function () {
    $domElement = createDOMElement('<a href="https://example.com" class="link">Link</a>');
    $element = new Element($domElement);
    
    expect($element->getAttribute('href'))->toBe('https://example.com');
    expect($element->getAttribute('class'))->toBe('link');
    expect($element->getAttribute('nonexistent'))->toBeNull();
});

it('returns null for attributes on text nodes', function () {
    $textNode = createTextNode('Plain text');
    $element = new Element($textNode);
    
    expect($element->getAttribute('any'))->toBeNull();
});

it('can get all attributes', function () {
    $domElement = createDOMElement('<img src="image.jpg" alt="Test image" width="100">');
    $element = new Element($domElement);
    
    $attributes = $element->getAllAttributes();
    
    expect($attributes)->toHaveKey('src');
    expect($attributes)->toHaveKey('alt');
    expect($attributes)->toHaveKey('width');
    expect($attributes['src'])->toBe('image.jpg');
    expect($attributes['alt'])->toBe('Test image');
    expect($attributes['width'])->toBe('100');
});

it('returns empty array for attributes on elements without attributes', function () {
    $domElement = createDOMElement('<p>No attributes</p>');
    $element = new Element($domElement);
    
    expect($element->getAllAttributes())->toBe([]);
});

it('returns empty array for attributes on text nodes', function () {
    $textNode = createTextNode('Plain text');
    $element = new Element($textNode);
    
    expect($element->getAllAttributes())->toBe([]);
});

it('can access the underlying DOM node', function () {
    $domElement = createDOMElement('<p>Test</p>');
    $element = new Element($domElement);
    
    expect($element->getNode())->toBe($domElement);
});

it('can set final asciidoc content', function () {
    $dom = new DOMDocument();
    $dom->loadHTML('<html><body><p>Original</p></body></html>');
    
    $pElement = $dom->getElementsByTagName('p')->item(0);
    $element = new Element($pElement);
    
    $element->setFinalAsciidoc('Replaced content');
    
    // The original element should be replaced with a text node
    $body = $dom->getElementsByTagName('body')->item(0);
    expect($body->textContent)->toBe('Replaced content');
});