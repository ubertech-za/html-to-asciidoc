<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface;
use UbertechZa\HtmlToAsciidoc\ElementInterface;

class HeaderConverter implements ConverterInterface, ConfigurationAwareInterface
{
    /** @var Configuration */
    protected $config;

    public function setConfig(Configuration $config): void
    {
        $this->config = $config;
    }

    public function convert(ElementInterface $element): string
    {
        $level = (int) substr($element->getTagName(), 1, 1);
        
        if (strlen($element->getValue()) === 0) {
            return "\n";
        }

        return $this->createAsciidocHeader($level, $element->getValue(), $element->getAttribute('id'));
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
    }

    private function createAsciidocHeader(int $level, string $content, ?string $id = null): string
    {
        $result = '';
        
        // Add anchor if id attribute exists and anchor generation is enabled
        $generateAnchors = $this->config->getOption('generate_anchors', true);
        if ($generateAnchors && $id !== null && $id !== '') {
            $result .= '[[' . $id . ']]' . "\n";
        }
        
        $prefix = str_repeat('=', $level) . ' ';
        $result .= $prefix . $content . "\n\n";
        
        return $result;
    }
}