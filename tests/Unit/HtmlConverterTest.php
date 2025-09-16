<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\HtmlConverter;
use UbertechZa\HtmlToAsciidoc\Environment;
use UbertechZa\HtmlToAsciidoc\Configuration;

it('can be instantiated with default options', function () {
    $converter = new HtmlConverter();
    
    expect($converter)->toBeInstanceOf(HtmlConverter::class);
    expect($converter->getEnvironment())->toBeInstanceOf(Environment::class);
    expect($converter->getConfig())->toBeInstanceOf(Configuration::class);
});

it('can be instantiated with custom options', function () {
    $options = [
        'header_style' => 'setext',
        'hard_break' => true,
    ];
    
    $converter = new HtmlConverter($options);
    
    expect($converter->getConfig()->getOption('header_style'))->toBe('setext');
    expect($converter->getConfig()->getOption('hard_break'))->toBe(true);
});

it('can be instantiated with environment object', function () {
    $environment = Environment::createDefaultEnvironment(['test_option' => 'value']);
    $converter = new HtmlConverter($environment);
    
    expect($converter->getEnvironment())->toBe($environment);
    expect($converter->getConfig()->getOption('test_option'))->toBe('value');
});

it('returns empty string for empty input', function () {
    $converter = new HtmlConverter();
    
    expect($converter->convert(''))->toBe('');
    expect($converter->convert('   '))->toBe('');
    expect($converter->convert("\n\t "))->toBe('');
});

it('can be invoked as a callable', function () {
    $converter = new HtmlConverter();
    
    $result = $converter('<p>Hello World</p>');
    
    expect($result)->toContain('Hello World');
});

it('throws exception for invalid HTML structure', function () {
    $converter = new HtmlConverter();
    
    $converter->convert('invalid html without proper structure');
})->throws(InvalidArgumentException::class, 'Invalid HTML was provided');

it('can set options after instantiation', function () {
    $converter = new HtmlConverter();
    
    $converter->setOptions(['hard_break' => true, 'header_style' => 'setext']);
    
    expect($converter->getConfig()->getOption('hard_break'))->toBe(true);
    expect($converter->getConfig()->getOption('header_style'))->toBe('setext');
});

it('sanitizes HTML wrapper tags from output', function () {
    $converter = new HtmlConverter();
    
    $result = $converter->convert('<p>Test content</p>');
    
    expect($result)->not->toContain('<html>');
    expect($result)->not->toContain('<body>');
    expect($result)->not->toContain('<?xml');
    expect($result)->toContain('Test content');
});

it('handles suppress errors option', function () {
    $converter = new HtmlConverter(['suppress_errors' => false]);
    
    // This should not throw an exception even with suppress_errors disabled
    // as we provide valid HTML
    $result = $converter->convert('<p>Valid HTML</p>');
    
    expect($result)->toContain('Valid HTML');
});

it('processes nested elements correctly', function () {
    $converter = new HtmlConverter();
    
    $html = '<div><p><strong>Bold</strong> and <em>italic</em> text</p></div>';
    $result = $converter->convert($html);
    
    expect($result)->toContain('*Bold*');
    expect($result)->toContain('_italic_');
});

it('skips content inside pre and code blocks during conversion', function () {
    $converter = new HtmlConverter();
    
    $html = '<pre><div>This div should not be processed as div</div></pre>';
    $result = $converter->convert($html);
    
    // The div inside pre should be treated as literal content, not converted
    expect($result)->toContain('<div>This div should not be processed as div</div>');
});

it('handles remove_nodes option correctly', function () {
    $converter = new HtmlConverter(['remove_nodes' => 'script style']);
    
    $html = '<div><p>Keep this</p><script>Remove this</script><style>Remove this too</style></div>';
    $result = $converter->convert($html);
    
    expect($result)->toContain('Keep this');
    expect($result)->not->toContain('Remove this');
    expect($result)->not->toContain('Remove this too');
});