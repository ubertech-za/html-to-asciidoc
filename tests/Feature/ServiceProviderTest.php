<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocConverter;
use UbertechZa\HtmlToAsciidoc\HtmlConverter;
use UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocServiceProvider;

describe('Service Provider', function () {
    
    it('registers the main converter', function () {
        $converter = app(HtmlToAsciiDocConverter::class);
        
        expect($converter)->toBeInstanceOf(HtmlToAsciiDocConverter::class);
    });

    it('registers the html converter', function () {
        $converter = app(HtmlConverter::class);
        
        expect($converter)->toBeInstanceOf(HtmlConverter::class);
    });

    it('registers the facade binding', function () {
        $converter = app('html-to-asciidoc');
        
        expect($converter)->toBeInstanceOf(HtmlToAsciiDocConverter::class);
    });

    it('provides singleton instances', function () {
        $converter1 = app(HtmlToAsciiDocConverter::class);
        $converter2 = app(HtmlToAsciiDocConverter::class);
        
        expect($converter1)->toBe($converter2);
    });

    it('facade binding resolves to same instance as class binding', function () {
        $converterClass = app(HtmlToAsciiDocConverter::class);
        $converterFacade = app('html-to-asciidoc');
        
        expect($converterClass)->toBe($converterFacade);
    });

    it('service provider provides correct services', function () {
        $serviceProvider = new HtmlToAsciiDocServiceProvider(app());
        $provides = $serviceProvider->provides();
        
        expect($provides)->toContain(HtmlToAsciiDocConverter::class);
        expect($provides)->toContain(HtmlConverter::class);
        expect($provides)->toContain('html-to-asciidoc');
    });

    it('can resolve and use converter through container', function () {
        $converter = app(HtmlToAsciiDocConverter::class);
        $result = $converter->convert('<h1>Container Test</h1>');
        
        expect($result)->toContain('= Container Test');
    });

    it('html converter can be used independently', function () {
        $htmlConverter = app(HtmlConverter::class);
        $result = $htmlConverter->convert('<p>Direct <strong>HTML</strong> converter test</p>');
        
        expect($result)->toContain('Direct *HTML* converter test');
    });
});