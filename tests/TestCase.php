<?php

namespace Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use UbertechZa\HtmlToAsciidoc\HtmlToAsciiDocServiceProvider;
use UbertechZa\HtmlToAsciidoc\Facades\HtmlToAsciidoc;

abstract class TestCase extends OrchestraTestCase
{
    /**
     * Get package providers.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            HtmlToAsciiDocServiceProvider::class,
        ];
    }

    /**
     * Get package aliases.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<string, class-string>
     */
    protected function getPackageAliases($app): array
    {
        return [
            'HtmlToAsciidoc' => HtmlToAsciidoc::class,
        ];
    }
}