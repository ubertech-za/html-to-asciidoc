<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

use DOMNode;
use DOMElement;
use DOMText;

class Element implements ElementInterface
{
    /** @var DOMNode */
    protected $node;

    public function __construct(DOMNode $node)
    {
        $this->node = $node;
    }

    public function getTagName(): string
    {
        return strtolower($this->node->nodeName);
    }

    public function getValue(): string
    {
        return $this->node->nodeValue ?? '';
    }

    public function hasChildren(): bool
    {
        return $this->node->hasChildNodes();
    }

    /**
     * @return ElementInterface[]
     */
    public function getChildren(): array
    {
        $children = [];
        
        if ($this->node->hasChildNodes()) {
            foreach ($this->node->childNodes as $child) {
                $children[] = new self($child);
            }
        }
        
        return $children;
    }

    /**
     * @param string[] $tagNames
     */
    public function isDescendantOf(array $tagNames): bool
    {
        $parent = $this->node->parentNode;
        
        while ($parent !== null) {
            if (in_array(strtolower($parent->nodeName), $tagNames, true)) {
                return true;
            }
            $parent = $parent->parentNode;
        }
        
        return false;
    }

    public function setFinalAsciidoc(string $asciidoc): void
    {
        // Create a new text node with the AsciiDoc content
        $asciidocNode = $this->node->ownerDocument->createTextNode($asciidoc);
        
        // Replace the current node with the AsciiDoc text node
        if ($this->node->parentNode !== null) {
            $this->node->parentNode->replaceChild($asciidocNode, $this->node);
        }
    }

    public function getAttribute(string $name): ?string
    {
        if ($this->node instanceof DOMElement) {
            return $this->node->getAttribute($name) ?: null;
        }
        
        return null;
    }

    /**
     * @return string[]
     */
    public function getAllAttributes(): array
    {
        $attributes = [];
        
        if ($this->node instanceof DOMElement && $this->node->hasAttributes()) {
            foreach ($this->node->attributes as $attribute) {
                $attributes[$attribute->name] = $attribute->value;
            }
        }
        
        return $attributes;
    }

    public function getNode(): DOMNode
    {
        return $this->node;
    }
}