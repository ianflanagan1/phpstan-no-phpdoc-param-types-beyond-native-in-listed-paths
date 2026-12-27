<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters;

use PhpParser\Comment\Doc;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\PhpDocParser\Ast\Node as PhpDocNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\ParamTagValueNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\VarTagValueNode;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\ConstExprParser;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\PhpDocParser\Parser\TokenIterator;
use PHPStan\PhpDocParser\Parser\TypeParser;
use PHPStan\PhpDocParser\ParserConfig;

/**
 * Finds the tag in a method's own docblocks that gives a parameter the PHPDoc type PHPStan takes
 */
final readonly class PhpDocParamTags
{
    /** The tags PHPStan reads, the one it takes last where several name the parameter */
    private const array PARAM_TAG_NAMES = ['@param', '@psalm-param', '@phpstan-param'];

    private const array VAR_TAG_NAMES = ['@var', '@psalm-var', '@phpstan-var'];

    private Lexer $lexer;

    private PhpDocParser $phpDocParser;

    public function __construct()
    {
        // Its own parser, not PHPStan's service, since the messages quote each type as written,
        // which needs the token indexes PHPStan's parser doesn't record
        $config = new ParserConfig(['lines' => true, 'indexes' => true]);
        $constExprParser = new ConstExprParser($config);
        $this->lexer = new Lexer($config);
        $this->phpDocParser = new PhpDocParser($config, new TypeParser($config, $constExprParser), $constExprParser);
    }

    /**
     * The tag that types the parameter: a promoted constructor parameter's own `@var`, which
     * PHPStan takes first, else the method's `@param`. Null where neither docblock has one, so
     * the PHPDoc type is inherited.
     */
    public function find(ClassMethod $method, Param $param, string $name): ?PhpDocParamTag
    {
        $paramDocComment = $param->getDocComment();

        if ($param->isPromoted() && $paramDocComment !== null) {
            $tag = $this->last($paramDocComment, self::VAR_TAG_NAMES, $name);

            if ($tag !== null) {
                return $tag;
            }
        }

        $methodDocComment = $method->getDocComment();

        return $methodDocComment === null ? null : $this->last($methodDocComment, self::PARAM_TAG_NAMES, $name);
    }

    /**
     * @param list<string> $tagNames in the order PHPStan reads them, each overriding the one before
     */
    private function last(Doc $docComment, array $tagNames, string $name): ?PhpDocParamTag
    {
        $tokens = $this->lexer->tokenize($docComment->getText());
        $found = null;

        foreach ($this->phpDocParser->parse(new TokenIterator($tokens))->getTags() as $tag) {
            $value = $tag->value;
            $variable = match (true) {
                $value instanceof ParamTagValueNode => $value->parameterName,
                $value instanceof VarTagValueNode => $value->variableName,
                default => null,
            };

            if (
                ($value instanceof ParamTagValueNode || $value instanceof VarTagValueNode)
                && in_array($tag->name, $tagNames, true)
                && in_array($variable, ['$' . $name, ...($value instanceof VarTagValueNode ? [''] : [])], true)
                && ($found === null || array_search($tag->name, $tagNames, true) >= array_search($found->name, $tagNames, true))
            ) {
                $found = PhpDocParamTag::of(
                    $tag->name,
                    self::source($value->type, $tokens),
                    $docComment->getStartLine() + self::index($tag, 'startLine') - 1,
                );
            }
        }

        return $found;
    }

    /**
     * The node's text as the docblock writes it
     *
     * @param list<array{string, int, int}> $tokens
     */
    private static function source(PhpDocNode $node, array $tokens): string
    {
        $start = self::index($node, 'startIndex');

        return implode('', array_column(array_slice($tokens, $start, self::index($node, 'endIndex') - $start + 1), 0));
    }

    private static function index(PhpDocNode $node, string $attribute): int
    {
        $value = $node->getAttribute($attribute);

        return is_int($value) ? $value : 1;
    }
}
