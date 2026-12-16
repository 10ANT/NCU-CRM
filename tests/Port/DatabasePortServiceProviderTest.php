<?php

declare(strict_types = 1);

use Symfony\Component\Process\Process;

it('registers the port when the loaded configuration uses MySQL', function () {
    $code = <<<'PHP'
        require 'vendor/autoload.php';

        $app = new Illuminate\Foundation\Application(getcwd());
        $app->instance('config', new Illuminate\Config\Repository([
            'database' => ['connections' => ['landlord' => ['driver' => 'mysql']]],
        ]));

        (new App\Providers\DatabasePortServiceProvider($app))->register();

        echo $app->bound(Illuminate\Database\Schema\Blueprint::class) ? 'registered' : 'missing';
        PHP;

    $process = new Process([PHP_BINARY, '-r', $code], dirname(__DIR__, 2), ['DB_DRIVER' => 'pgsql']);
    $process->mustRun();

    expect($process->getOutput())->toBe('registered');
});
