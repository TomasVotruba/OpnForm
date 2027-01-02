<?php

declare(strict_types=1);

namespace Tests\Lint;

use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;

final class PestExpectations
{
    private const array CONSTANT_MATCHERS = ['true' => 'toBeTrue', 'false' => 'toBeFalse', 'null' => 'toBeNull'];

    public static function issue(Expr $expr): ?string
    {
        if (!$expr instanceof MethodCall || !$expr->name instanceof Identifier || $expr->name->name !== 'toBe'
            || $expr->isFirstClassCallable()) {
            return null;
        }

        $expected = $expr->getArgs()[0]->value ?? null;
        if ($expected instanceof ConstFetch && isset(self::CONSTANT_MATCHERS[$expected->name->toLowerString()])) {
            return 'Use ' . self::CONSTANT_MATCHERS[$expected->name->toLowerString()] . '() over toBe().';
        }

        // Only a direct expect(count(...))->toBe(...), a later matcher may still need the number.
        $actual = self::singleArgument($expr->var, 'expect');
        if ($actual !== null && self::singleArgument($actual, 'count') !== null) {
            return 'Use toHaveCount() over comparing count().';
        }

        return null;
    }

    private static function singleArgument(Expr $expr, string $function): ?Expr
    {
        if (!$expr instanceof FuncCall || !$expr->name instanceof Name || $expr->name->toLowerString() !== $function
            || count($expr->getRawArgs()) !== 1) {
            return null;
        }
        $arg = $expr->getRawArgs()[0];

        return $arg instanceof Arg && !$arg->unpack ? $arg->value : null;
    }
}
