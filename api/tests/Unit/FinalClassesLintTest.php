<?php

use Tests\Lint\NativeDeclarations;

it('requires final requests and events unless they are extended or mocked', function (): void {
    $lint = new NativeDeclarations();
    $lint->inspect('app/Http/Requests/Example.php', <<<'CODE'
        <?php
        namespace App\Http\Requests;
        class Eligible {}
        final class Done {}
        abstract class Base {}
        class Parent_ {}
        final class Child extends Parent_ {}
        class Mocked {}
        CODE);
    $lint->inspect('app/Events/Example.php', '<?php namespace App\Events; class Happened {}');
    $lint->inspect('app/Models/Example.php', '<?php namespace App\Models; class Example {}');
    $lint->inspect('tests/Example.php', '<?php Mockery::mock(\App\Http\Requests\Mocked::class);');

    expect($lint->errors())->toBe([
        'app/Http/Requests/Example.php:3 Declare class Eligible final.',
        'app/Events/Example.php:1 Declare class Happened final.',
    ]);
});
