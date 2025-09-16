<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc\Converter;

use UbertechZa\HtmlToAsciidoc\Configuration;
use UbertechZa\HtmlToAsciidoc\ConfigurationAwareInterface;
use UbertechZa\HtmlToAsciidoc\ElementInterface;
use UbertechZa\HtmlToAsciidoc\PreConverterInterface;

class TableConverter implements ConverterInterface, ConfigurationAwareInterface, PreConverterInterface
{
    /** @var Configuration */
    protected $config;

    public function setConfig(Configuration $config): void
    {
        $this->config = $config;
    }

    public function preConvert(ElementInterface $element): void
    {
        // Pre-processing can be done here if needed
    }

    public function convert(ElementInterface $element): string
    {
        $tag = $element->getTagName();

        switch ($tag) {
            case 'table':
                return $this->convertTable($element);
            case 'thead':
            case 'tbody':
            case 'tfoot':
                return $this->convertTableSection($element);
            case 'tr':
                return $this->convertTableRow($element);
            case 'th':
            case 'td':
                return $this->convertTableCell($element);
            default:
                return $element->getValue();
        }
    }

    private function convertTable(ElementInterface $element): string
    {
        $content = trim($element->getValue());
        
        if ($content === '') {
            return '';
        }

        return "\n|===\n" . $content . "\n|===\n\n";
    }

    private function convertTableSection(ElementInterface $element): string
    {
        // For thead, tbody, tfoot - just return the content
        return $element->getValue();
    }

    private function convertTableRow(ElementInterface $element): string
    {
        // Each row should end with a newline
        $content = trim($element->getValue());
        return $content . "\n";
    }

    private function convertTableCell(ElementInterface $element): string
    {
        $content = trim($element->getValue());
        
        if ($content === '') {
            return '| ';
        }
        
        // Check if this cell contains complex content (lists, code blocks, etc.)
        if ($this->hasComplexContent($element)) {
            // Use AsciiDoc cell format for complex content
            $content = $this->formatComplexCellContent($content);
            return 'a|' . $content . ' ';
        }
        
        // For simple content, normalize whitespace
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim($content);
        
        // Start each cell with | and add space after content
        return '|' . $content . ' ';
    }

    private function hasComplexContent(ElementInterface $element): bool
    {
        $content = $element->getValue();
        
        // Check if content contains patterns that indicate complex formatting
        $patterns = [
            '/\n\*\s/',      // List items starting with *
            '/\n\.\s/',      // Numbered list items
            '/\n----/',      // Code blocks
            '/\n>/',         // Blockquotes
            '/\n\n/',        // Multiple line breaks (indicating structured content)
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $content)) {
                return true;
            }
        }
        
        // Also check if content has multiple lines with list-like patterns
        $lines = explode("\n", trim($content));
        if (count($lines) > 1) {
            foreach ($lines as $line) {
                $trimmedLine = trim($line);
                if (preg_match('/^\*\s|^\.\s|^>/', $trimmedLine)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    private function formatComplexCellContent(string $content): string
    {
        // For complex content, preserve line breaks but clean up excessive spacing
        $content = preg_replace('/\n{3,}/', "\n\n", $content);  // Max 2 consecutive newlines
        $content = preg_replace('/^[ \t]+/m', '', $content);    // Remove leading whitespace from lines
        $content = preg_replace('/[ \t]+$/m', '', $content);    // Remove trailing whitespace from lines
        
        // Ensure blank line before list items (AsciiDoc requirement)
        // Only add blank line before list if the previous line is not empty and not already a list item
        $content = preg_replace('/([^\n*.])\n(\*\s|\.\s)/', '$1' . "\n\n" . '$2', $content);
        
        // Remove extra blank lines between consecutive list items in table cells for compactness
        $content = preg_replace('/(\*\s[^\n]*)\n\n(\*\s|\.\s)/', '$1' . "\n" . '$2', $content);
        $content = preg_replace('/(\.\s[^\n]*)\n\n(\*\s|\.\s)/', '$1' . "\n" . '$2', $content);
        
        return "\n" . trim($content) . "\n";
    }

    /**
     * @return string[]
     */
    public function getSupportedTags(): array
    {
        return ['table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td'];
    }
}