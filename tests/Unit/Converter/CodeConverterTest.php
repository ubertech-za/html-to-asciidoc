<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Converter\CodeConverter;
use UbertechZa\HtmlToAsciidoc\Element;

function createCodeElement(string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><code>{$content}</code></body></html>");
    $element = $dom->getElementsByTagName('code')->item(0);
    return new Element($element);
}

it('converts code elements to inline code markup', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('echo "Hello World"');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('`echo "Hello World"`');
});

it('handles empty code elements', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('``');
});

it('handles code with special characters', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('if ($var === "test") { return true; }');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('`if ($var === "test") { return true; }`');
});

it('handles code with backticks', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('`command`');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('``command``');
});

it('handles code with HTML entities', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('&lt;div&gt;content&lt;/div&gt;');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('`<div>content</div>`');
});

it('handles multiline code content', function () {
    $converter = new CodeConverter();
    $element = createCodeElement("line1\nline2\nline3");
    
    $result = $converter->convert($element);
    
    expect($result)->toBe("`line1\nline2\nline3`");
});

it('handles code with whitespace', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('  spaced code  ');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('`  spaced code  `');
});

it('supports code tags', function () {
    $converter = new CodeConverter();
    $supportedTags = $converter->getSupportedTags();
    
    expect($supportedTags)->toBe(['code']);
});

it('handles code with numbers and symbols', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('$variable = 123 + 456;');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('`$variable = 123 + 456;`');
});

it('handles code with quotes', function () {
    $converter = new CodeConverter();
    $element = createCodeElement('echo \'single\' and "double" quotes');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('`echo \'single\' and "double" quotes`');
});