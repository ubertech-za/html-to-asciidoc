<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Converter\ImageConverter;
use UbertechZa\HtmlToAsciidoc\Converter\TableConverter;
use UbertechZa\HtmlToAsciidoc\Converter\BlockquoteConverter;
use UbertechZa\HtmlToAsciidoc\Converter\HorizontalRuleConverter;
use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\Element;

function createImageElement(string $src, string $alt = '', array $attributes = []): Element
{
    $dom = new DOMDocument();
    $attributeString = "src=\"{$src}\" alt=\"{$alt}\"";
    
    foreach ($attributes as $key => $value) {
        $attributeString .= " {$key}=\"{$value}\"";
    }
    
    $html = "<html><body><img {$attributeString}></body></html>";
    $dom->loadHTML("<?xml encoding=\"UTF-8\">{$html}");
    $element = $dom->getElementsByTagName('img')->item(0);
    return new Element($element);
}

function createTableElement(string $tag, string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><{$tag}>{$content}</{$tag}></body></html>");
    $element = $dom->getElementsByTagName($tag)->item(0);
    return new Element($element);
}

function createBlockquoteElement(string $content): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><blockquote>{$content}</blockquote></body></html>");
    $element = $dom->getElementsByTagName('blockquote')->item(0);
    return new Element($element);
}

function createHrElement(): Element
{
    $dom = new DOMDocument();
    $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><hr></body></html>");
    $element = $dom->getElementsByTagName('hr')->item(0);
    return new Element($element);
}

describe('ImageConverter', function () {
    it('converts img elements to asciidoc format', function () {
        $converter = new ImageConverter();
        $element = createImageElement('/images/test.png', 'Test Image');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('image::/images/test.png[Test Image]');
    });

    it('handles images without alt text', function () {
        $converter = new ImageConverter();
        $element = createImageElement('/images/test.png');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('image::/images/test.png[]');
    });

    it('handles images without src attribute', function () {
        $dom = new DOMDocument();
        $dom->loadHTML("<?xml encoding=\"UTF-8\"><html><body><img alt=\"No source\"></body></html>");
        $element = new Element($dom->getElementsByTagName('img')->item(0));
        
        $converter = new ImageConverter();
        $result = $converter->convert($element);
        
        expect($result)->toBe('No source');
    });

    it('supports img tags', function () {
        $converter = new ImageConverter();
        $supportedTags = $converter->getSupportedTags();
        
        expect($supportedTags)->toBe(['img']);
    });
});

describe('TableConverter', function () {
    it('converts table elements', function () {
        $converter = new TableConverter();
        $element = createTableElement('table', '<tr><td>Cell 1</td><td>Cell 2</td></tr>');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("\n|===\nCell 1Cell 2\n|===\n\n");
    });

    it('converts tr elements', function () {
        $converter = new TableConverter();
        $element = createTableElement('tr', '<td>Cell 1</td><td>Cell 2</td>');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("Cell 1Cell 2\n");
    });

    it('converts td elements', function () {
        $converter = new TableConverter();
        $element = createTableElement('td', 'Cell content');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('|Cell content ');
    });

    it('converts th elements', function () {
        $converter = new TableConverter();
        $element = createTableElement('th', 'Header content');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('|Header content ');
    });

    it('handles empty tables', function () {
        $converter = new TableConverter();
        $element = createTableElement('table', '');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('');
    });

    it('supports all table-related tags', function () {
        $converter = new TableConverter();
        $supportedTags = $converter->getSupportedTags();
        
        expect($supportedTags)->toBe(['table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td']);
    });

    it('can be configured', function () {
        $converter = new TableConverter();
        $config = new Configuration(['test_option' => 'value']);
        
        $converter->setConfig($config);
        
        // Test that it implements ConfigurationAwareInterface
        expect($converter)->toBeInstanceOf(\UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface::class);
    });
});

describe('BlockquoteConverter', function () {
    it('converts blockquote elements', function () {
        $converter = new BlockquoteConverter();
        $element = createBlockquoteElement('This is a quote.');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("\n> This is a quote.\n\n");
    });

    it('handles multiline blockquotes', function () {
        $converter = new BlockquoteConverter();
        $element = createBlockquoteElement("Line 1\nLine 2\nLine 3");
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("\n> Line 1\n> Line 2\n> Line 3\n\n");
    });

    it('handles empty blockquotes', function () {
        $converter = new BlockquoteConverter();
        $element = createBlockquoteElement('');
        
        $result = $converter->convert($element);
        
        expect($result)->toBe('');
    });

    it('supports blockquote tags', function () {
        $converter = new BlockquoteConverter();
        $supportedTags = $converter->getSupportedTags();
        
        expect($supportedTags)->toBe(['blockquote']);
    });
});

describe('HorizontalRuleConverter', function () {
    it('converts hr elements', function () {
        $converter = new HorizontalRuleConverter();
        $element = createHrElement();
        
        $result = $converter->convert($element);
        
        expect($result)->toBe("\n'''\n\n");
    });

    it('supports hr tags', function () {
        $converter = new HorizontalRuleConverter();
        $supportedTags = $converter->getSupportedTags();
        
        expect($supportedTags)->toBe(['hr']);
    });
});