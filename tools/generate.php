<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$generated = 'src/Internal/Generated';
$check = $argc === 2 && $argv[1] === '--check';
$output = $check ? sys_get_temp_dir() . '/yini-antlr-' . bin2hex(random_bytes(8)) : $generated;
$command = [
    'java',
    '-jar', 'libs/antlr4/antlr-4.13.2-complete.jar',
    '-Dlanguage=PHP', '-visitor', '-no-listener',
    '-package', 'Yini\Internal\Generated',
    '-Xexact-output-dir', '-o', $output,
    'grammar/v1.0.0-rc.7/YiniLexer.g4',
    'grammar/v1.0.0-rc.7/YiniParser.g4',
];

$exitCode = 0;
try {
    $process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes, $root);
    if ($process === false || proc_close($process) !== 0) {
        throw new RuntimeException('ANTLR generation failed.');
    }

    if ($check) {
        $actual = array_map('basename', glob("$output/*"));
        $expected = array_map('basename', glob("$root/$generated/*"));
        if ($actual !== $expected) {
            throw new RuntimeException('Generated file list differs. Run task generate.');
        }
        foreach ($actual as $name) {
            $committed = str_replace("\r\n", "\n", file_get_contents("$root/$generated/$name"));
            $regenerated = str_replace("\r\n", "\n", file_get_contents("$output/$name"));
            if ($committed !== $regenerated) {
                throw new RuntimeException("Generated file $name differs. Run task generate.");
            }
        }
        echo "Generated parser matches the RC7 grammar.\n";
    }
} catch (RuntimeException $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n");
    $exitCode = 1;
} finally {
    if ($check && is_dir($output)) {
        foreach (glob("$output/*") as $file) {
            unlink($file);
        }
        rmdir($output);
    }
}

exit($exitCode);
