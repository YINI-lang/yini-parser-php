<?php

declare(strict_types=1);

$command = [PHP_BINARY];
if (PHP_OS_FAMILY === 'Windows' && !extension_loaded('mbstring')) {
    // Windows PHP ZIP builds ship the extension in the exe's ext directory.
    $mbstring = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'ext' . DIRECTORY_SEPARATOR . 'php_mbstring.dll';
    if (is_file($mbstring)) {
        $command[] = '-d';
        $command[] = "extension=$mbstring";
    }
}

$command[] = dirname(__DIR__) . '/vendor/bin/phpunit';
$process = proc_open([...$command, ...array_slice($argv, 1)], [STDIN, STDOUT, STDERR], $pipes);
exit($process === false ? 1 : proc_close($process));
