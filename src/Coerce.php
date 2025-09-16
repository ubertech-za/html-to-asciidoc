<?php

declare(strict_types=1);

namespace UbertechZa\HtmlToAsciidoc;

class Coerce
{
    /**
     * @param mixed $value
     */
    public static function toString($value): string
    {
        if (is_string($value)) {
            return $value;
        }
        
        if (is_numeric($value)) {
            return (string) $value;
        }
        
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        
        if ($value === null) {
            return '';
        }
        
        if (is_object($value) && method_exists($value, '__toString')) {
            return (string) $value;
        }
        
        return '';
    }
}