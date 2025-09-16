<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Converter\LinkConverter;
use UbertechZa\HtmlToAsciidoc\Element;

function createLinkElement(string $href, string $content, array $attributes = []): Element
{
    $dom = new DOMDocument();
    $attributeString = '';
    
    foreach ($attributes as $key => $value) {
        $attributeString .= " {$key}=\"{$value}\"";
    }
    
    $html = "<html><body><a href=\"{$href}\"{$attributeString}>{$content}</a></body></html>";
    $dom->loadHTML("<?xml encoding=\"UTF-8\">{$html}");
    $element = $dom->getElementsByTagName('a')->item(0);
    return new Element($element);
}

function createLinkElementWithoutHref(string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><a>{$content}</a></body></html>");
    $element = $dom->getElementsByTagName('a')->item(0);
    return new Element($element);
}

it('converts links with different text to asciidoc format', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('https://example.com', 'Example Site');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('https://example.com[Example Site]');
});

it('converts links with same text as href to just the URL', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('https://example.com', 'https://example.com');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('https://example.com');
});

it('converts links with empty text to just the URL', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('https://example.com', '');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('https://example.com');
});

it('handles links without href attribute', function () {
    $converter = new LinkConverter();
    $element = createLinkElementWithoutHref('Just text');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('Just text');
});

it('handles relative URLs', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('/internal-page', 'Internal Page');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('/internal-page[Internal Page]');
});

it('handles mailto links', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('mailto:test@example.com', 'Email Us');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('mailto:test@example.com[Email Us]');
});

it('handles anchor links', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('#section1', 'Go to Section 1');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('#section1[Go to Section 1]');
});

it('handles complex link text with markup', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('https://example.com', 'Visit Our Site!');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('https://example.com[Visit Our Site!]');
});

it('supports anchor tags', function () {
    $converter = new LinkConverter();
    $supportedTags = $converter->getSupportedTags();
    
    expect($supportedTags)->toBe(['a']);
});

it('handles links with special characters in URL', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('https://example.com/path?param=value&other=test', 'Complex URL');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('https://example.com/path?param=value&other=test[Complex URL]');
});

it('handles empty href attribute', function () {
    $converter = new LinkConverter();
    $element = createLinkElement('', 'Empty href');
    
    $result = $converter->convert($element);
    
    expect($result)->toBe('[Empty href]');
});