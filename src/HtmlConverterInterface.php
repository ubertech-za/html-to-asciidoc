<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

interface HtmlConverterInterface
{
    public function convert(string $html): string;
}