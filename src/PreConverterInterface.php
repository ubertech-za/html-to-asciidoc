<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

interface PreConverterInterface
{
    public function preConvert(ElementInterface $element): void;
}