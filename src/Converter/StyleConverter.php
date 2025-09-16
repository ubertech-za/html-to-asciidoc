<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class StyleConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        // CSS styles should not be included in AsciiDoc content
        return '';
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['style'];
    }
}