<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Configuration;

it('can be instantiated with empty options', function () {
    $config = new Configuration();
    
    expect($config)->toBeInstanceOf(Configuration::class);
});

it('can be instantiated with options', function () {
    $options = [
        'header_style' => 'atx',
        'hard_break' => true,
        'custom_option' => 'value'
    ];
    
    $config = new Configuration($options);
    
    expect($config->getOption('header_style'))->toBe('atx');
    expect($config->getOption('hard_break'))->toBe(true);
    expect($config->getOption('custom_option'))->toBe('value');
});

it('returns default value for non-existent options', function () {
    $config = new Configuration();
    
    expect($config->getOption('nonexistent'))->toBeNull();
    expect($config->getOption('nonexistent', 'default'))->toBe('default');
    expect($config->getOption('nonexistent', false))->toBe(false);
    expect($config->getOption('nonexistent', 42))->toBe(42);
});

it('can set individual options', function () {
    $config = new Configuration();
    
    $config->setOption('test_key', 'test_value');
    
    expect($config->getOption('test_key'))->toBe('test_value');
});

it('can merge additional options', function () {
    $config = new Configuration(['initial' => 'value']);
    
    $config->merge([
        'new_option' => 'new_value',
        'another' => 123
    ]);
    
    expect($config->getOption('initial'))->toBe('value');
    expect($config->getOption('new_option'))->toBe('new_value');
    expect($config->getOption('another'))->toBe(123);
});

it('merge overwrites existing options', function () {
    $config = new Configuration(['option' => 'original']);
    
    $config->merge(['option' => 'updated']);
    
    expect($config->getOption('option'))->toBe('updated');
});

it('handles various data types in options', function () {
    $config = new Configuration([
        'string' => 'text',
        'integer' => 42,
        'boolean_true' => true,
        'boolean_false' => false,
        'array' => ['item1', 'item2'],
        'null' => null
    ]);
    
    expect($config->getOption('string'))->toBe('text');
    expect($config->getOption('integer'))->toBe(42);
    expect($config->getOption('boolean_true'))->toBe(true);
    expect($config->getOption('boolean_false'))->toBe(false);
    expect($config->getOption('array'))->toBe(['item1', 'item2']);
    expect($config->getOption('null'))->toBe(null);
});