<?php

declare(strict_types=1);

use Yini\Exception\FileReadException;
use Yini\Exception\ParseException;
use Yini\Parser;

require dirname(__DIR__) . '/vendor/autoload.php';

$options = [];
for ($index = 1; $index < $argc; $index += 2) {
    $name = $argv[$index];
    if (!in_array($name, ['--input', '--mode'], true) || isset($options[$name]) || !isset($argv[$index + 1])) {
        fwrite(STDERR, "Usage: php tools/yini-test-adapter.php --input <path> [--mode lenient|strict]\n");
        exit(2);
    }
    $options[$name] = $argv[$index + 1];
}

$mode = $options['--mode'] ?? 'lenient';
$path = $options['--input'] ?? '';
if ($path === '' || !in_array($mode, ['lenient', 'strict'], true)) {
    fwrite(STDERR, "Provide a file with --input and select lenient or strict with --mode.\n");
    exit(2);
}

try {
    $result = (new Parser())->load($path, strict: $mode === 'strict');
    foreach ($result->warnings as $warning) {
        fwrite(STDERR, "Warning: $warning\n");
    }
    echo json_encode($result->data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION), "\n";
} catch (ParseException $exception) {
    foreach ($exception->warnings as $warning) {
        fwrite(STDERR, "Warning: $warning\n");
    }
    foreach ($exception->diagnostics as $diagnostic) {
        fwrite(STDERR, "Error: $diagnostic\n");
    }
    exit(1);
} catch (FileReadException | JsonException $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
