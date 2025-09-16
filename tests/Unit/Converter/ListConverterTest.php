<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Converter\ListBlockConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ListItemConverter;
use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\Element;

function createListElement(string $tag, string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><{$tag}>{$content}</{$tag}></body></html>");
    $element = $dom->getElementsByTagName($tag)->item(0);
    return new Element($element);
}

function createListItemElement(string $content, string $parentTag = 'ul'): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><{$parentTag}><li>{$content}</li></{$parentTag}></body></html>");
    $element = $dom->getElementsByTagName('li')->item(0);
    return new Element($element);
}

describe('ListBlockConverter', function () {
    it('converts ul elements', function () {
        $converter = new ListBlockConverter();
        $element = createListElement('ul', '<li>Item 1</li><li>Item 2</li>');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("Item 1Item 2\n");
    });

    it('converts ol elements', function () {
        $converter = new ListBlockConverter();
        $element = createListElement('ol', '<li>Item 1</li><li>Item 2</li>');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("Item 1Item 2\n");
    });

    it('handles empty lists', function () {
        $converter = new ListBlockConverter();
        $element = createListElement('ul', '');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('');
    });

    it('supports ul and ol tags', function () {
        $converter = new ListBlockConverter();
        $supportedTags = $converter->getSupportedTags();
        
        expect($supportedTags)->toBe(['ul', 'ol']);
    });
});

describe('ListItemConverter', function () {
    it('converts li elements in ul to asterisk bullets', function () {
        $converter = new ListItemConverter();
        $element = createListItemElement('First item', 'ul');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("* First item\n");
    });

    it('converts li elements in ol to dot bullets', function () {
        $converter = new ListItemConverter();
        $element = createListItemElement('First item', 'ol');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe(". First item\n");
    });

    it('handles empty list items', function () {
        $converter = new ListItemConverter();
        $element = createListItemElement('', 'ul');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('');
    });

    it('handles list items with whitespace', function () {
        $converter = new ListItemConverter();
        $element = createListItemElement('  Item with spaces  ', 'ul');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("* Item with spaces\n");
    });

    it('supports li tags', function () {
        $converter = new ListItemConverter();
        $supportedTags = $converter->getSupportedTags();
        
        expect($supportedTags)->toBe(['li']);
    });

    it('can be configured', function () {
        $converter = new ListItemConverter();
        $config = new Configuration(['test_option' => 'value']);
        
        $converter->setConfig($config);
        
        // Access protected config property via reflection for testing
        $reflection = new ReflectionClass($converter);
        $configProperty = $reflection->getProperty('config');
        $configProperty->setAccessible(true);
        
        expect($configProperty->getValue($converter))->toBe($config);
    });

    it('defaults to unordered list style for orphaned li elements', function () {
        $dom = new DOMDocument();
        $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><li>Orphaned item</li></body></html>");
        $element = new Element($dom->getElementsByTagName('li')->item(0));
        
        $converter = new ListItemConverter();
        $result = $converter->convert($element);
        
        expect($result)->toBe("* Orphaned item\n");
    });
});