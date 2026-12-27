<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters;

use Override;
use PhpParser\Node;
use PhpParser\Node\Param;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ExtendedParameterReflection;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Generic\TemplateType;
use PHPStan\Type\MixedType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeTraverser;
use PHPStan\Type\VerbosityLevel;

/**
 * Reports each parameter of a public method of a class under the configured paths whose PHPDoc
 * type says more than its native type. A framework calls such a method through reflection, so
 * PHPStan checks no call against the PHPDoc type, and takes it as true in the body.
 *
 * @implements Rule<InClassMethodNode>
 */
final readonly class NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule implements Rule
{
    /** @var list<list<string>> each path's segments, absolute */
    private array $directories;

    private PhpDocParamTags $phpDocParamTags;

    /**
     * @param string $workingDirectory the directory the paths are relative to
     * @param list<string> $paths the directories whose classes a framework calls through reflection
     */
    public function __construct(private string $workingDirectory, array $paths)
    {
        $this->directories = array_map(
            static fn (string $path): array => Paths::absolute($workingDirectory, $path),
            $paths,
        );
        $this->phpDocParamTags = new PhpDocParamTags();
    }

    #[Override]
    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $method = $node->getOriginalNode();
        $class = $node->getClassReflection();

        if (!$method->isPublic() || !$class->isClass() || !$this->isUnderPaths($class->getFileName())) {
            return [];
        }

        $errors = [];
        $parameters = $node->getMethodReflection()->getOnlyVariant()->getParameters();

        foreach ($method->params as $index => $param) {
            $parameter = $parameters[$index] ?? null;

            if ($parameter !== null && self::saysMoreThanNative($parameter)) {
                $errors[] = $this->error($class->isAnonymous() ? null : $class->getName(), $method, $param, $parameter);
            }
        }

        return $errors;
    }

    private function isUnderPaths(?string $fileName): bool
    {
        if ($fileName === null) {
            return false;
        }

        $file = Paths::absolute($this->workingDirectory, $fileName);

        foreach ($this->directories as $directory) {
            if (Paths::contains($directory, $file)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether every value of the PHPDoc type is one of the native type, and some value of the
     * native type is not one of the PHPDoc type. A PHPDoc type that is wider, or incompatible,
     * PHPStan does not take, and reports itself. A template type says only what its bound says.
     */
    private static function saysMoreThanNative(ExtendedParameterReflection $parameter): bool
    {
        $phpDocType = self::bounds($parameter->getPhpDocType(), []);
        $nativeType = $parameter->getNativeType();

        return $nativeType->isSuperTypeOf($phpDocType)->yes() && !$phpDocType->isSuperTypeOf($nativeType)->yes();
    }

    /**
     * The type with each template type in it replaced by its bound. A template type within its own
     * bound (`T of Comparable<T>`) becomes `mixed` there, which says nothing more of it.
     *
     * @param list<string> $within the template types whose bounds are being replaced
     */
    private static function bounds(Type $type, array $within): Type
    {
        return TypeTraverser::map($type, static function (Type $type, callable $traverse) use ($within): Type {
            if (!$type instanceof TemplateType) {
                return $traverse($type);
            }

            $name = $type->getScope()->describe() . ' ' . $type->getName();

            return in_array($name, $within, true)
                ? new MixedType()
                : self::bounds($type->getBound(), [...$within, $name]);
        });
    }

    /**
     * @param ?string $className null for an anonymous class
     */
    private function error(?string $className, Node\Stmt\ClassMethod $method, Param $param, ExtendedParameterReflection $parameter): IdentifierRuleError
    {
        $methodName = $method->name->toString();
        $variable = '$' . $parameter->getName();
        $tag = $this->phpDocParamTags->find($method, $param, $parameter->getName());
        $nativeType = NativeTypes::source($param->type);

        $error = RuleErrorBuilder::message(sprintf(
            '%s takes `%s` as `%s` by %s, but a framework calls it through reflection, and nothing checks that call against the tag.',
            $className === null
                ? sprintf("The anonymous class's `%s()`", $methodName)
                : sprintf('`%s::%s()`', self::shortName($className), $methodName),
            $variable,
            $tag->type ?? $parameter->getPhpDocType()->describe(VerbosityLevel::precise()),
            $tag === null ? 'a PHPDoc tag it inherits' : 'PHPDoc',
        ))
            ->identifier('drivingAdapter.phpDocParamType')
            ->line($tag->line ?? $param->getStartLine());

        $declare = $nativeType === null
            ? NativeTypes::covering($parameter->getPhpDocType())
            : null;
        $parse = 'and pass the value to a factory method that parses it and returns a Result.';

        $tip = match (true) {
            $tag !== null && $nativeType !== null => sprintf('Declare only the native type (`%s %s`): delete the `%s` tag, %s', $nativeType, $variable, $tag->name, $parse),
            $tag !== null && $declare !== null => sprintf('Declare only the native type (`%s %s`): add it, delete the `%s` tag, %s', $declare, $variable, $tag->name, $parse),
            $tag !== null => sprintf('Give `%s` a native type that covers `%s`, delete the `%s` tag, %s', $variable, $parameter->getPhpDocType()->describe(VerbosityLevel::precise()), $tag->name, $parse),
            $nativeType !== null => sprintf('Give `%s()` its own PHPDoc `@param %s %s`, which says no more than the native type and replaces the inherited tag, %s', $methodName, $nativeType, $variable, $parse),
            $declare !== null => sprintf('Declare the native type (`%1$s %2$s`), give `%3$s()` its own PHPDoc `@param %1$s %2$s`, which replaces the inherited tag, %4$s', $declare, $variable, $methodName, $parse),
            default => sprintf('Give `%s` a native type that covers `%s`, and `%s()` its own PHPDoc `@param` of that type, which replaces the inherited tag, %s', $variable, $parameter->getPhpDocType()->describe(VerbosityLevel::precise()), $methodName, $parse),
        };

        return $error->tip($tip . " Don't check the value with `assert()` or a check that throws in the method; parse it in the factory method.")->build();
    }

    private static function shortName(string $className): string
    {
        $separator = strrpos($className, '\\');

        return $separator === false ? $className : substr($className, $separator + 1);
    }
}
