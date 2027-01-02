<?php

use Tests\Lint\NativeDeclarations;

it('requires specific matchers for constants and counts', function (): void {
    $lint = new NativeDeclarations();
    $lint->inspect('tests/Example.php', <<<'CODE'
        <?php
        expect($x)->toBe(true);
        expect($x)->not->toBe(null);
        expect($x)->toBeString()->and($y)->toBe(FALSE);
        expect(count($rows))->toBe(3);
        expect($x)->toBeTrue();
        expect($rows)->toHaveCount(3);
        expect(count($rows))->toBeGreaterThan(3);
        expect($x)->toBe('true');
        expect(count(...$args))->toBe(3);
        $x->toBe(...);
        CODE);

    expect($lint->errors())->toBe([
        'tests/Example.php:2 Use toBeTrue() over toBe().',
        'tests/Example.php:3 Use toBeNull() over toBe().',
        'tests/Example.php:4 Use toBeFalse() over toBe().',
        'tests/Example.php:5 Use toHaveCount() over comparing count().',
    ]);
});

it('checks expectations in tests only', function (): void {
    $lint = new NativeDeclarations();
    $lint->inspect('app/Example.php', '<?php $x->toBe(true);');

    expect($lint->errors())->toBeEmpty();
});
