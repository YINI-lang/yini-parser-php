# Usage

Run `composer install` in the repository checkout and require `vendor/autoload.php` in your PHP entry point.

```php
require __DIR__ . '/vendor/autoload.php';

$parser = new Yini\Parser();
$config = $parser->load(__DIR__ . '/config.yini');
$request = $parser->parse("^ Request\nlimit = 32\n/END", strict: true);
echo $request->data->Request->limit;
```

`load()` accepts a file path. `parse()` accepts UTF-8 text. Both methods return a `Yini\ParseResult`. Its `data` property is a `stdClass`. Sections and inline objects are also `stdClass` instances, lists are PHP arrays, and scalar values use PHP strings, integers, floats, booleans, and `null`. Use `$result->data->{'quoted name'}` for names that require braces in PHP.

## Parsing modes

The default is lenient. To use strict validation, pass `strict: true` to either method. A strict document needs exactly one explicit top-level section, all members inside sections, and an `/END` terminator.

The caller selects the mode. An `@yini strict` declaration raises an error in lenient mode. An `@yini lenient` declaration produces a warning in strict mode and strict validation continues.

## Warnings and errors

```php
try {
    $result = $parser->load('config.yini');
    foreach ($result->warnings as $warning) {
        error_log((string) $warning);
    }
} catch (Yini\Exception\ParseException $error) {
    foreach ($error->diagnostics as $diagnostic) {
        error_log((string) $diagnostic);
    }
} catch (Yini\Exception\FileReadException $error) {
    error_log($error->getMessage());
}
```

A diagnostic has a message, line and column when available, and an optional code. Line and column numbers start at one. `ParseException::$warnings` contains warnings collected before a parsing failure.
