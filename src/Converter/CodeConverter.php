<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class CodeConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        $content = $element->getValue();

        // Inline code uses backticks in AsciiDoc, but not when inside <pre> blocks
        if ($element->getTagName() === 'code') {
            // Don't add backticks if this code element is inside a pre block
            if ($element->isDescendantOf(['pre'])) {
                return $content;
            }
            return '`' . $content . '`';
        }

        return $content;
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['code'];
    }
}