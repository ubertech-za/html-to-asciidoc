<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\ElementInterface;

class LinkConverter implements ConverterInterface
{
    public function convert(ElementInterface $element): string
    {
        $href = $element->getAttribute('href');
        $content = $element->getValue();

        if ($href === null) {
            return $content;
        }

        // AsciiDoc link syntax: https://url[text] for absolute URLs, link:url[text] for relative URLs
        if ($content === '' || $content === $href) {
            return $href;
        }

        // Check for fragment identifier (anchor link)
        if (strpos($href, '#') === 0) {
            $anchor = substr($href, 1); // Remove the # symbol
            if ($content === $href || $content === $anchor) {
                // Just the anchor reference
                return '<<' . $anchor . '>>';
            }
            // Anchor with custom text
            return '<<' . $anchor . ',' . $content . '>>';
        }

        // Check if URL is absolute (has protocol)
        if (preg_match('/^https?:\/\//', $href)) {
            return $href . '[' . $content . ']';
        }

        // For relative URLs, use link: prefix
        return 'link:' . $href . '[' . $content . ']';
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['a'];
    }
}