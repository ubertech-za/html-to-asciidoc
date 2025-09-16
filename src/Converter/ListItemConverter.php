<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface;
use UbertechZa\HtmlToAsciidoc\ElementInterface;

class ListItemConverter implements ConverterInterface, ConfigurationAwareInterface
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
        
        if ($content === '') {
            return '';
        }

        // Determine nesting level and list style
        $nestingLevel = $this->getNestingLevel($element);
        $listStyle = $this->getListStyle($element, $nestingLevel);
        
        return $listStyle . ' ' . $content . "\n";
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['li'];
    }

    private function getListStyle(ElementInterface $element, int $nestingLevel): string
    {
        // Find the immediate parent list type
        $parent = $element->getNode()->parentNode;
        $isOrdered = false;
        
        while ($parent !== null) {
            $parentName = strtolower($parent->nodeName);
            if ($parentName === 'ol') {
                $isOrdered = true;
                break;
            } elseif ($parentName === 'ul') {
                $isOrdered = false;
                break;
            }
            $parent = $parent->parentNode;
        }
        
        if ($isOrdered) {
            return str_repeat('.', $nestingLevel);
        } else {
            return str_repeat('*', $nestingLevel);
        }
    }

    private function getNestingLevel(ElementInterface $element): int
    {
        $level = 1;
        $currentNode = $element->getNode();
        
        // Walk up the DOM tree counting nested list levels
        while ($currentNode !== null) {
            $currentNode = $currentNode->parentNode;
            
            if ($currentNode === null) {
                break;
            }
            
            $nodeName = strtolower($currentNode->nodeName);
            
            // If we find a list item, we're inside a nested list
            if ($nodeName === 'li') {
                $level++;
            }
        }
        
        return $level;
    }
}