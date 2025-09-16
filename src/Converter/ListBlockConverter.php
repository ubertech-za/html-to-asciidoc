<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class ListBlockConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        $content = trim($element->getValue());
        
        if ($content === '') {
            return '';
        }

        // AsciiDoc requires a blank line before lists
        return "\n" . $content . "\n";
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['ul', 'ol'];
    }
}