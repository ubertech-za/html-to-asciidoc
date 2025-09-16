<?php

declare(strict_types=1);

use UbertechZa\HtmlToAsciidoc\Coerce;

it('converts strings to strings', function () {
    expect(Coerce::toString('hello'))->toBe('hello');
    expect(Coerce::toString(''))->toBe('');
    expect(Coerce::toString('123'))->toBe('123');
});

it('converts integers to strings', function () {
    expect(Coerce::toString(123))->toBe('123');
    expect(Coerce::toString(0))->toBe('0');
    expect(Coerce::toString(-456))->toBe('-456');
});

it('converts floats to strings', function () {
    expect(Coerce::toString(123.45))->toBe('123.45');
    expect(Coerce::toString(0.0))->toBe('0');
    expect(Coerce::toString(-123.45))->toBe('-123.45');
});

it('converts booleans to strings', function () {
    expect(Coerce::toString(true))->toBe('1');
    expect(Coerce::toString(false))->toBe('0');
});

it('converts null to empty string', function () {
    expect(Coerce::toString(null))->toBe('');
});

it('converts objects with __toString to strings', function () {
    $object = new class {
        public function __toString(): string
        {
            return 'stringified object';
        }
    };
    
    expect(Coerce::toString($object))->toBe('stringified object');
});

it('returns empty string for objects without __toString', function () {
    $object = new stdClass();
    
    expect(Coerce::toString($object))->toBe('');
});

it('returns empty string for arrays', function () {
    expect(Coerce::toString(['item1', 'item2']))->toBe('');
    expect(Coerce::toString([]))->toBe('');
});

it('returns empty string for resources', function () {
    $resource = fopen('php://memory', 'r');
    
    expect(Coerce::toString($resource))->toBe('');
    
    fclose($resource);
});