<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

use UbertechZa\HtmlToAsciidoc\Contracts\Converter;

class HtmlToAsciiDocConverter implements Converter
{
    /** @var HtmlConverter */
    private $htmlConverter;

    /**
     * @param array<string, mixed> $options
     */
    public function __construct(array $options = [])
    {
        $this->htmlConverter = new HtmlConverter($options);
    }

    public function convert($input): string
    {
        $html = (string) $input;
        
        if (trim($html) === '') {
            return '';
        }

        return $this->htmlConverter->convert($html);
    }

    public function getHtmlConverter(): HtmlConverter
    {
        return $this->htmlConverter;
    }

    /**
     * @param array<string, mixed> $options
     * @return $this
     */
    public function setOptions(array $options): self
    {
        $this->htmlConverter->setOptions($options);
        return $this;
    }
}
