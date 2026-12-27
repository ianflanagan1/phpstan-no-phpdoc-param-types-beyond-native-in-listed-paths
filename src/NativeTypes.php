<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters;

use PhpParser\Node;
use PhpParser\Node\ComplexType;
use PhpParser\Node\Identifier;
use PhpParser\Node\IntersectionType;
use PhpParser\Node\Name;
use PhpParser\Node\NullableType;
use PhpParser\Node\UnionType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * The native types the tips name
 */
final readonly class NativeTypes
{
    private function __construct()
    {
    }

    /**
     * The native type a parameter declares, as the code writes it, or null where it declares none
     */
    public static function source(Identifier|Name|ComplexType|null $type): ?string
    {
        return match (true) {
            $type === null => null,
            $type instanceof NullableType => '?' . self::source($type->type),
            $type instanceof UnionType => implode('|', array_map(
                static fn (Node $member): string => $member instanceof IntersectionType
                    ? '(' . self::source($member) . ')'
                    : (string) self::source($member),
                $type->types,
            )),
            $type instanceof IntersectionType => implode('&', array_map(self::source(...), $type->types)),
            $type instanceof Name => self::name($type),
            $type instanceof Identifier => $type->toString(),
            default => null,
        };
    }

    /**
     * The one native type that holds every value of a PHPDoc type, where PHPStan knows it for
     * certain, else null
     */
    public static function covering(Type $phpDocType): ?string
    {
        if ($phpDocType->isNull()->yes()) {
            return null;
        }

        $type = TypeCombinator::removeNull($phpDocType);
        $objectClassNames = $type->getObjectClassNames();
        $native = match (true) {
            $type->isArray()->yes() => 'array',
            $type->isInteger()->yes() => 'int',
            $type->isString()->yes() => 'string',
            $type->isFloat()->yes() => 'float',
            $type->isBoolean()->yes() => 'bool',
            $type->isObject()->yes() && count($objectClassNames) === 1 => '\\' . $objectClassNames[0],
            default => null,
        };

        return $native !== null && $phpDocType->isNull()->maybe() ? '?' . $native : $native;
    }

    private static function name(Name $name): string
    {
        $original = $name->getAttribute('originalName');

        return $original instanceof Name ? $original->toCodeString() : $name->toCodeString();
    }
}
