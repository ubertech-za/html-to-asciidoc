<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

interface ConfigurationAwareInterface
{
    public function setConfig(Configuration $config): void;
}