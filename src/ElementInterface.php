<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

interface ElementInterface
{
    public function getTagName(): string;
    
    public function getValue(): string;
    
    public function hasChildren(): bool;
    
    /**
     * @return ElementInterface[]
     */
    public function getChildren(): array;
    
    /**
     * @param string[] $tagNames
     */
    public function isDescendantOf(array $tagNames): bool;
    
    public function setFinalAsciidoc(string $asciidoc): void;
    
    public function getAttribute(string $name): ?string;
    
    /**
     * @return string[]
     */
    public function getAllAttributes(): array;
}