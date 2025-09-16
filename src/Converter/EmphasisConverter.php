<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class EmphasisConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        $content = $element->getValue();
        
        if (trim($content) === '') {
            return '';
        }

        $tag = $element->getTagName();
        
        switch ($tag) {
            case 'em':
            case 'i':
                return '_' . $content . '_';
            case 'strong':
            case 'b':
                return '*' . $content . '*';
            default:
                return $content;
        }
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['em', 'i', 'strong', 'b'];
    }
}