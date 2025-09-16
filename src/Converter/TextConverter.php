<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class TextConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        $text = $element->getValue();
        
        // Only normalize excessive whitespace, preserve single spaces between words
        // Convert tabs, multiple spaces, and newlines to single spaces
        $text = preg_replace('/[\t\r\n]+/', ' ', $text);
        $text = preg_replace('/  +/', ' ', $text);
        
        return $text;
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['#text'];
    }
}