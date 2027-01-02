<?php

declare(strict_types=1);

namespace Tests\Lint;

use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\Int_;

final class ResponseAsserts
{
    private const array ASSERTS = [
        200 => 'assertOk',
        201 => 'assertCreated',
        202 => 'assertAccepted',
        204 => 'assertNoContent',
        400 => 'assertBadRequest',
        401 => 'assertUnauthorized',
        402 => 'assertPaymentRequired',
        403 => 'assertForbidden',
        404 => 'assertNotFound',
        409 => 'assertConflict',
        410 => 'assertGone',
        422 => 'assertUnprocessable',
        429 => 'assertTooManyRequests',
        500 => 'assertInternalServerError',
        503 => 'assertServiceUnavailable',
    ];

    public static function issue(Expr $expr): ?string
    {
        if ((!$expr instanceof MethodCall && !$expr instanceof NullsafeMethodCall) || $expr->isFirstClassCallable()
            || !$expr->name instanceof Identifier || $expr->name->toLowerString() !== 'assertstatus') {
            return null;
        }

        // Variable codes and codes without a named assert keep assertStatus().
        $status = $expr->getArgs()[0]->value ?? null;
        $assert = $status instanceof Int_ ? self::ASSERTS[$status->value] ?? null : null;

        return $assert === null ? null : "Use {$assert}() over assertStatus({$status->value}).";
    }
}
