<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class DefaultConverter implements ConverterInterface
{
    public const DEFAULT_CONVERTER = '__DEFAULT__';

    public function convert(ElementInterface $element): string
    {
        return $element->getValue();
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return [self::DEFAULT_CONVERTER];
    }
}