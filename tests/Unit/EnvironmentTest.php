<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Environment;
use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\Converter\DefaultConverter;
use UbertechZa\HtmlToAsciidoc\Converter\HeaderConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ConverterInterface;
use UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface;

// Mock converter for testing
class TestConverter implements ConverterInterface, ConfigurationAwareInterface
{
    private $config;
    
    public function setConfig(\UbertechZa\HtmlToAsciidoc\Configuration $config): void
    {
        $this->config = $config;
    }
    
    public function getConfig(): ?\UbertechZa\HtmlToAsciidoc\Configuration
    {
        return $this->config;
    }
    
    public function convert(\UbertechZa\HtmlToAsciidoc\ElementInterface $element): string
    {
        return 'test-converted';
    }
    
    public function getSupportedTags(): array
    {
        return ['test'];
    }
}

it('can be instantiated with empty config', function () {
    $env = new Environment();
    
    expect($env)->toBeInstanceOf(Environment::class);
    expect($env->getConfig())->toBeInstanceOf(Configuration::class);
});

it('can be instantiated with config array', function () {
    $config = ['test_option' => 'value'];
    $env = new Environment($config);
    
    expect($env->getConfig()->getOption('test_option'))->toBe('value');
});

it('automatically adds default converter on instantiation', function () {
    $env = new Environment();
    
    $converter = $env->getConverterByTag('nonexistent');
    
    expect($converter)->toBeInstanceOf(DefaultConverter::class);
});

it('can add custom converters', function () {
    $env = new Environment();
    $testConverter = new TestConverter();
    
    $env->addConverter($testConverter);
    
    $converter = $env->getConverterByTag('test');
    
    expect($converter)->toBe($testConverter);
});

it('sets config on configuration-aware converters', function () {
    $env = new Environment(['test_config' => 'value']);
    $testConverter = new TestConverter();
    
    $env->addConverter($testConverter);
    
    expect($testConverter->getConfig())->toBe($env->getConfig());
    expect($testConverter->getConfig()->getOption('test_config'))->toBe('value');
});

it('returns default converter for unsupported tags', function () {
    $env = new Environment();
    
    $converter = $env->getConverterByTag('unsupported');
    
    expect($converter)->toBeInstanceOf(DefaultConverter::class);
});

it('can create default environment with all converters', function () {
    $env = Environment::createDefaultEnvironment();
    
    // Test that various converters are available
    expect($env->getConverterByTag('h1'))->toBeInstanceOf(HeaderConverter::class);
    expect($env->getConverterByTag('p'))->not->toBeInstanceOf(DefaultConverter::class);
    expect($env->getConverterByTag('strong'))->not->toBeInstanceOf(DefaultConverter::class);
    expect($env->getConverterByTag('a'))->not->toBeInstanceOf(DefaultConverter::class);
});

it('creates default environment with custom config', function () {
    $config = ['custom' => 'value'];
    $env = Environment::createDefaultEnvironment($config);
    
    expect($env->getConfig()->getOption('custom'))->toBe('value');
});

it('converter supports multiple tags', function () {
    $env = new Environment();
    
    // Mock a converter that supports multiple tags
    $multiTagConverter = new class implements ConverterInterface {
        public function convert(\UbertechZa\HtmlToAsciidoc\ElementInterface $element): string
        {
            return 'multi-tag-converted';
        }
        
        public function getSupportedTags(): array
        {
            return ['tag1', 'tag2', 'tag3'];
        }
    };
    
    $env->addConverter($multiTagConverter);
    
    expect($env->getConverterByTag('tag1'))->toBe($multiTagConverter);
    expect($env->getConverterByTag('tag2'))->toBe($multiTagConverter);
    expect($env->getConverterByTag('tag3'))->toBe($multiTagConverter);
});

it('later added converters can override earlier ones', function () {
    $env = new Environment();
    
    $firstConverter = new TestConverter();
    $secondConverter = new class implements ConverterInterface {
        public function convert(\UbertechZa\HtmlToAsciidoc\ElementInterface $element): string
        {
            return 'second-converter';
        }
        
        public function getSupportedTags(): array
        {
            return ['test'];
        }
    };
    
    $env->addConverter($firstConverter);
    $env->addConverter($secondConverter);
    
    expect($env->getConverterByTag('test'))->toBe($secondConverter);
});