<?php

use Tests\Lint\NativeDeclarations;

it('requires pest() over uses() in tests', function (): void {
    $lint = new NativeDeclarations();
    $lint->inspect('tests/Example.php', <<<'CODE'
        <?php
        uses(Tests\TestCase::class);
        uses()->group('oidc');
        pest()->extend(Tests\TestCase::class)->group('oidc');
        $config->uses(Tests\TestCase::class);
        CODE);

    expect($lint->errors())->toBe([
        'tests/Example.php:2 Configure Pest with pest() over uses().',
        'tests/Example.php:3 Configure Pest with pest() over uses().',
    ]);
});
