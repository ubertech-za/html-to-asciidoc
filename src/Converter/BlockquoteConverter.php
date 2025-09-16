<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class BlockquoteConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        $content = trim($element->getValue());

        if ($content === '') {
            return '';
        }

        // AsciiDoc quote block syntax
        $lines = explode("\n", $content);
        $quotedLines = array_map(function($line) {
            return '> ' . $line;
        }, $lines);

        return "\n" . implode("\n", $quotedLines) . "\n\n";
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['blockquote'];
    }
}