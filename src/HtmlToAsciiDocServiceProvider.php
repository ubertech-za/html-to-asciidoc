<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

// Only define this class if Laravel is available
if (!class_exists(\Illuminate\Support\ServiceProvider::class)) {
    return;
}

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class HtmlToAsciiDocServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        // Register the main converter
        $this->app->singleton(HtmlToAsciiDocConverter::class, function (Application $app) {
            return new HtmlToAsciiDocConverter();
        });

        // Register the facade binding
        $this->app->singleton('html-to-asciidoc', function (Application $app) {
            return $app->make(HtmlToAsciiDocConverter::class);
        });

        // Register the core HTML converter
        $this->app->singleton(HtmlConverter::class, function (Application $app) {
            return new HtmlConverter();
        });
    }

    /**
     * Bootstrap the service provider.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/html-to-asciidoc.php' => config_path('html-to-asciidoc.php'),
            ], 'config');
        }
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            HtmlToAsciiDocConverter::class,
            HtmlConverter::class,
            'html-to-asciidoc',
        ];
    }
}
