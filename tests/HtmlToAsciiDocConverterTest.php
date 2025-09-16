<?php

use UbertechZa\HtmlToAsciiDoc\HtmlToAsciiDocConverter;

it('converts a simple paragraph', fn () => expect((new HtmlToAsciiDocConverter())->convert('<p>Hello World</p>'))->toContain('Hello World'));
