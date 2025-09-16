<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface;
use UbertechZa\HtmlToAsciidoc\ElementInterface;

class ParagraphConverter implements ConverterInterface, ConfigurationAwareInterface
{
    /** @var Configuration */
    protected $config;

    public function setConfig(Configuration $config): void
    {
        $this->config = $config;
    }

    public function convert(ElementInterface $element): string
    {
        $content = trim($element->getValue());
        $id = $element->getAttribute('id');
        
        if ($content === '') {
            return '';
        }

        $result = '';
        
        // Add anchor if id attribute exists and anchor generation is enabled
        $generateAnchors = $this->config->getOption('generate_anchors', true);
        if ($generateAnchors && $id !== null && $id !== '') {
            $result .= '[[' . $id . ']]' . "\n";
        }
        
        $result .= $content . "\n\n";
        
        return $result;
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['p'];
    }
}