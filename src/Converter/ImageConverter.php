<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface;
use UbertechZa\HtmlToAsciidoc\ElementInterface;

class ImageConverter implements ConverterInterface, ConfigurationAwareInterface
{
    /** @var Configuration */
    protected $config;

    public function setConfig(Configuration $config): void
    {
        $this->config = $config;
    }

    public function convert(ElementInterface $element): string
    {
        $src = $element->getAttribute('src');
        $alt = $element->getAttribute('alt') ?? '';

        if ($src === null) {
            return $alt;
        }

        // Convert relative URLs to absolute if base URL is configured
        $processedSrc = $this->processImageUrl($src);

        // AsciiDoc image syntax: image:path[alt text] for inline, image::path[alt text] for block
        // For most cases, inline images are more appropriate
        return 'image:' . $processedSrc . '[' . $alt . ']';
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['img'];
    }

    private function processImageUrl(string $src): string
    {
        $baseUrl = $this->config->getOption('base_url');
        
        // If no base URL is configured, return the original src
        if ($baseUrl === null) {
            return $src;
        }

        // If the src is already absolute (has protocol), return as-is
        if (preg_match('/^https?:\/\//', $src)) {
            return $src;
        }

        // If the src is a relative URL starting with /, combine with base URL
        if (strpos($src, '/') === 0) {
            return rtrim($baseUrl, '/') . $src;
        }

        // If the src is a relative path (no leading /), combine with base URL
        return rtrim($baseUrl, '/') . '/' . $src;
    }
}