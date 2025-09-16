<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

class HtmlConverter implements HtmlConverterInterface
{
    /** @var Environment */
    protected $environment;

    /**
     * @param Environment|array<string, mixed> $options Environment object or configuration options
     */
    public function __construct($options = [])
    {
        if ($options instanceof Environment) {
            $this->environment = $options;
        } elseif (is_array($options)) {
            $defaults = [
                'header_style' => 'atx', // AsciiDoc uses = for headers, similar to ATX
                'suppress_errors' => true,
                'strip_tags' => false,
                'strip_placeholder_links' => false,
                'remove_nodes' => '',
                'hard_break' => false,
                'list_item_style' => '*', // AsciiDoc uses * for unordered lists
                'preserve_comments' => false,
                'table_header_separator' => '|===', // AsciiDoc table syntax
            ];

            $this->environment = Environment::createDefaultEnvironment($defaults);
            $this->environment->getConfig()->merge($options);
        }
    }

    public function getEnvironment(): Environment
    {
        return $this->environment;
    }

    public function getConfig(): Configuration
    {
        return $this->environment->getConfig();
    }

    public function __invoke(string $html): string
    {
        return $this->convert($html);
    }

    public function convert(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $document = $this->createDOMDocument($html);

        if (!($root = $document->getElementsByTagName('html')->item(0))) {
            throw new \InvalidArgumentException('Invalid HTML was provided');
        }

        $rootElement = new Element($root);
        $this->convertChildren($rootElement);

        $asciidoc = $document->saveHTML();

        if ($asciidoc === false) {
            throw new \RuntimeException('Unknown error occurred during HTML to AsciiDoc conversion');
        }

        return $this->sanitize($asciidoc);
    }

    private function createDOMDocument(string $html): \DOMDocument
    {
        $document = new \DOMDocument();

        if ($this->getConfig()->getOption('suppress_errors')) {
            libxml_use_internal_errors(true);
        }

        // Clean up IE conditional comments before DOM parsing
        $html = $this->cleanIeConditionalComments($html);

        $document->loadHTML('<?xml encoding="UTF-8">' . $html);
        $document->encoding = 'UTF-8';

        if ($this->getConfig()->getOption('suppress_errors')) {
            libxml_clear_errors();
        }

        return $document;
    }

    private function convertChildren(ElementInterface $element): void
    {
        // Don't convert HTML code inside <code> and <pre> blocks
        if ($element->isDescendantOf(['pre', 'code']) && $element->getTagName() !== 'code') {
            return;
        }

        // Give converter a chance to inspect/modify the DOM before children are converted
        $converter = $this->environment->getConverterByTag($element->getTagName());
        if ($converter instanceof PreConverterInterface) {
            $converter->preConvert($element);
        }

        // If the node has children, convert those first
        if ($element->hasChildren()) {
            foreach ($element->getChildren() as $child) {
                $this->convertChildren($child);
            }
        }

        // Now convert the original node
        $asciidoc = $this->convertToAsciidoc($element);
        $element->setFinalAsciidoc($asciidoc);
    }

    protected function convertToAsciidoc(ElementInterface $element): string
    {
        $tag = $element->getTagName();

        // Strip nodes named in remove_nodes
        $tagsToRemove = explode(' ', Coerce::toString($this->getConfig()->getOption('remove_nodes') ?? ''));
        if (in_array($tag, $tagsToRemove, true)) {
            return '';
        }

        $converter = $this->environment->getConverterByTag($tag);
        return $converter->convert($element);
    }

    protected function sanitize(string $asciidoc): string
    {
        $asciidoc = html_entity_decode($asciidoc, ENT_QUOTES, 'UTF-8');
        $asciidoc = preg_replace('/<!DOCTYPE [^>]+>/', '', $asciidoc);
        assert($asciidoc !== null);
        
        // Remove IE conditional comments that might have leaked through DOM parsing
        $asciidoc = preg_replace('/\[if [^\]]+\]>.*?<!\[endif\]/s', '', $asciidoc);
        
        $asciidoc = trim($asciidoc);

        // Remove unwanted HTML wrapper tags
        $unwanted = ['<?xml encoding="UTF-8">', '<html>', '</html>', '<body>', '</body>', '<head>', '</head>', '&#xD;'];

        foreach ($unwanted as $tag) {
            if (strpos($tag, '/') === false) {
                // Opening tags
                if (strpos($asciidoc, $tag) === 0) {
                    $asciidoc = substr($asciidoc, strlen($tag));
                }
            } else {
                // Closing tags
                if (strpos($asciidoc, $tag) === strlen($asciidoc) - strlen($tag)) {
                    $asciidoc = substr($asciidoc, 0, -strlen($tag));
                }
            }
        }

        // Clean up excessive whitespace and newlines
        $asciidoc = trim($asciidoc, "\n\r\0\x0B");
        
        // Remove multiple consecutive newlines (more than 2)
        $asciidoc = preg_replace('/\n{3,}/', "\n\n", $asciidoc);
        
        // Remove leading spaces from each line (indentation cleanup)
        $asciidoc = preg_replace('/^[ \t]+/m', '', $asciidoc);
        
        // Remove trailing spaces from each line
        $asciidoc = preg_replace('/[ \t]+$/m', '', $asciidoc);

        return $asciidoc;
    }

    private function cleanIeConditionalComments(string $html): string
    {
        // Remove IE conditional comments completely
        // Pattern matches: <!--[if condition]>...content...<![endif]-->
        $html = preg_replace('/<!--\s*\[if [^\]]+\]>.*?<!\[endif\]\s*-->/s', '', $html);
        
        return $html;
    }

    /**
     * @param array<string, mixed> $options
     * @return $this
     */
    public function setOptions(array $options)
    {
        $config = $this->getConfig();

        foreach ($options as $key => $option) {
            $config->setOption($key, $option);
        }

        return $this;
    }
}