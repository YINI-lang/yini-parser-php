# yini-parser-php

[![PHP 8.3 or newer](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](composer.json)
[![MIT license](https://img.shields.io/badge/License-MIT-blue)](LICENSE)

Read [YINI](https://github.com/YINI-lang/YINI-spec) configuration files from PHP. The parser targets YINI 1.0.0-RC.7 and requires 64-bit PHP 8.3 or newer with `mbstring`.

---

## Installation and usage

From a checkout, run `composer install`. Then load a configuration file through Composer's autoloader.

```php
require __DIR__ . '/vendor/autoload.php';

$parser = new Yini\Parser();
$result = $parser->load('tests/fixtures/lenient/weather-station.yini');
echo $result->data->Recorder->interval; // 45

$strict = $parser->load('tests/fixtures/strict/tram-depot.strict.yini', strict: true);
```

---

## Parsing modes

Lenient mode is the default. Strict mode requires a single top-level section and an `/END` terminator, among other RC7 rules. Successful parses return the configuration and any warnings. The usage guide covers string input, PHP value types, and error handling. [Usage guide](docs/usage.md)

---

## Dependencies

- **ANTLR4 PHP runtime** runs the parser code generated from the YINI grammar. It helps recognize the syntax of a YINI document. Composer installs the runtime and `psr/log`, the logging interface it uses.
- **PHP’s `mbstring` extension** helps the parser read UTF-8 text, decode Unicode escapes, and report character positions.
- **64-bit PHP** lets the parser represent the full range of YINI integers exactly.

The package includes the generated PHP code. Java runs the ANTLR4 generator when maintainers regenerate that code, and PHPUnit runs the project’s tests.

---

## Development and testing

The project has local smoke tests and a separate GitHub Actions workflow for the shared RC7 smoke suite on PHP 8.3, 8.4, 8.5, and 8.6. For setup, commands, and grammar regeneration, see the contributor guides. [Development guide](docs/development.md) · [Maintainer guide](docs/Maintainer.Doc.md)

---

## License

The PHP project uses the MIT license. The supplied grammar and ANTLR tool carry their own notices. [MIT license](LICENSE) · [Third-party notices](THIRD_PARTY_NOTICES.md)

---

^YINI ≡
