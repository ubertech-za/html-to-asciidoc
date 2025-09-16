<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Facades;

// Only define this class if Laravel is available
if (!class_exists(\Illuminate\Support\Facades\Facade::class)) {
    return;
}

use Illuminate\Support\Facades\Facade;

/**
 * @method static string convert(mixed $input)
 * @method static \UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocConverter setOptions(array $options)
 * @method static \UbertechZa\HtmlToAsciidoc\HtmlConverter getHtmlConverter()
 *
 * @see \UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocConverter
 */
class HtmlToAsciidoc extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'html-to-asciidoc';
    }
}