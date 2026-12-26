# yini-parser-php

Read [YINI](https://github.com/YINI-lang/YINI-spec) configuration files from PHP. The parser targets YINI 1.0.0-RC.7 and requires 64-bit PHP 8.3 or newer with `mbstring`.

From a checkout, run `composer install`. Then load a configuration file through Composer's autoloader.

```php
require __DIR__ . '/vendor/autoload.php';

$parser = new Yini\Parser();
$result = $parser->load('tests/fixtures/lenient/weather-station.yini');
echo $result->data->Recorder->interval; // 45

$strict = $parser->load('tests/fixtures/strict/tram-depot.strict.yini', strict: true);
```

Lenient mode is the default. Strict mode requires a single top-level section and an `/END` terminator, among other RC7 rules. Successful parses return the configuration and any warnings. The usage guide covers string input, PHP value types, and error handling. [Usage guide](docs/usage.md)

The project has local smoke tests and a separate GitHub Actions workflow for the shared RC7 smoke suite on PHP 8.3, 8.4, 8.5, and 8.6. For setup, commands, and grammar regeneration, see the contributor guides. [Development guide](docs/development.md) · [Maintainer guide](docs/Maintainer.Doc.md)

The PHP project uses the MIT license. The supplied grammar and ANTLR tool carry their own notices. [MIT license](LICENSE) · [Third-party notices](THIRD_PARTY_NOTICES.md)

^YINI ≡
