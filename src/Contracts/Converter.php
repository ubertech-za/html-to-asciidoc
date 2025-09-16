<?php

namespace UbertechZa\HtmlToAsciidoc\Contracts;

interface Converter
{
    /** @param mixed $input */
    public function convert($input): string;
}
