<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters;

/**
 * A PHPDoc tag that gives a parameter its type
 */
final readonly class PhpDocParamTag
{
    /**
     * @param string $name the tag's name, such as `@param`
     * @param string $type the type, as the docblock writes it
     * @param int $line the line of the file the tag is on
     */
    private function __construct(
        public string $name,
        public string $type,
        public int $line,
    ) {
    }

    public static function of(string $name, string $type, int $line): self
    {
        return new self($name, $type, $line);
    }
}
