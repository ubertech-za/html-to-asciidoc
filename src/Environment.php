<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

use UbertechZa\HtmlToAsciidoc\Converter\BlockquoteConverter;
use UbertechZa\HtmlToAsciidoc\Converter\CodeConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ConverterInterface;
use UbertechZa\HtmlToAsciidoc\Converter\DefaultConverter;
use UbertechZa\HtmlToAsciidoc\Converter\DivConverter;
use UbertechZa\HtmlToAsciidoc\Converter\EmphasisConverter;
use UbertechZa\HtmlToAsciidoc\Converter\HardBreakConverter;
use UbertechZa\HtmlToAsciidoc\Converter\HeaderConverter;
use UbertechZa\HtmlToAsciidoc\Converter\HorizontalRuleConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ImageConverter;
use UbertechZa\HtmlToAsciidoc\Converter\LinkConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ListBlockConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ListItemConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ParagraphConverter;
use UbertechZa\HtmlToAsciidoc\Converter\PreformattedConverter;
use UbertechZa\HtmlToAsciidoc\Converter\ScriptConverter;
use UbertechZa\HtmlToAsciidoc\Converter\StyleConverter;
use UbertechZa\HtmlToAsciidoc\Converter\TableConverter;
use UbertechZa\HtmlToAsciidoc\Converter\TextConverter;
use UbertechZa\HtmlToAsciidoc\Converter\TitleConverter;

final class Environment
{
    /** @var Configuration */
    protected $config;

    /** @var ConverterInterface[] */
    protected $converters = [];

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $this->config = new Configuration($config);
        $this->addConverter(new DefaultConverter());
    }

    public function getConfig(): Configuration
    {
        return $this->config;
    }

    public function addConverter(ConverterInterface $converter): void
    {
        if ($converter instanceof ConfigurationAwareInterface) {
            $converter->setConfig($this->config);
        }

        foreach ($converter->getSupportedTags() as $tag) {
            $this->converters[$tag] = $converter;
        }
    }

    public function getConverterByTag(string $tag): ConverterInterface
    {
        if (isset($this->converters[$tag])) {
            return $this->converters[$tag];
        }

        return $this->converters[DefaultConverter::DEFAULT_CONVERTER];
    }

    /**
     * @param array<string, mixed> $config
     */
    public static function createDefaultEnvironment(array $config = []): Environment
    {
        $environment = new static($config);

        $environment->addConverter(new BlockquoteConverter());
        $environment->addConverter(new CodeConverter());
        $environment->addConverter(new DivConverter());
        $environment->addConverter(new EmphasisConverter());
        $environment->addConverter(new HardBreakConverter());
        $environment->addConverter(new HeaderConverter());
        $environment->addConverter(new HorizontalRuleConverter());
        $environment->addConverter(new ImageConverter());
        $environment->addConverter(new LinkConverter());
        $environment->addConverter(new ListBlockConverter());
        $environment->addConverter(new ListItemConverter());
        $environment->addConverter(new ParagraphConverter());
        $environment->addConverter(new PreformattedConverter());
        $environment->addConverter(new ScriptConverter());
        $environment->addConverter(new StyleConverter());
        $environment->addConverter(new TableConverter());
        $environment->addConverter(new TextConverter());
        $environment->addConverter(new TitleConverter());

        return $environment;
    }
}