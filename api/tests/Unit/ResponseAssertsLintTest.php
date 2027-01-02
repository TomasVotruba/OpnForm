<?php

use Tests\Lint\NativeDeclarations;

it('requires named asserts for status codes that have one', function (): void {
    $lint = new NativeDeclarations();
    $lint->inspect('tests/Example.php', <<<'CODE'
        <?php
        $response->assertStatus(200)->assertJson([]);
        $this->getJson('/')->assertStatus(422);
        $response->assertOk();
        $response->assertStatus(419);
        $response->assertStatus($status);
        $response->assertStatus(...);
        CODE);

    expect($lint->errors())->toBe([
        'tests/Example.php:2 Use assertOk() over assertStatus(200).',
        'tests/Example.php:3 Use assertUnprocessable() over assertStatus(422).',
    ]);
});
