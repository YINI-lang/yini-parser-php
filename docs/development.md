# Development

Develop with 64-bit PHP 8.6 and keep the code compatible with PHP 8.3. Install Composer and Task. Enable `mbstring` and the extensions required by PHPUnit reported by Composer. Java is needed for grammar generation and the generated file check. Python 3.10 or later is needed for the shared smoke suite.

```sh
task install
task check
```

| Task | Purpose |
| --- | --- |
| `task install` | Install dependencies from `composer.lock`. |
| `task lint` | Check PHP syntax. |
| `task generate` | Generate the PHP lexer, parser, and visitor from the RC7 grammar. |
| `task check:generated` | Compare checked-in files with fresh ANTLR output. |
| `task build` | Validate Composer metadata and create a ZIP in `build/`. |
| `task test` | Run the unit, integration, and internal smoke tests. |
| `task test:unit` | Run the focused decoder unit tests. |
| `task test:smoke` | Run the internal smoke tests and print the lenient and strict fixture paths. |
| `task test:smoke:shared` | Run the pinned shared smoke suite in both modes. |
| `task check` | Run lint, the generated file check, package build, and internal tests. |

Run `task` to list the available commands. On Windows, the local test tasks can load `mbstring` from the PHP executable's `ext` directory for the test run. Composer and the shared smoke adapter use the extensions enabled in your PHP configuration. Run `php --ini` to locate that configuration.

Install the shared suite in a Python virtual environment with `python -m pip install yini-test-suite==0.4.0rc1`, then run `task test:smoke:shared` from the repository root.

Fixtures live in `tests/fixtures/lenient/` and `tests/fixtures/strict/`. Run the same fixture in both modes when the expected results differ. Test through `Yini\Parser` and assert warning or error locations when a change affects source positions.

Put decoder unit tests in `tests/Unit/` and public parser tests in `tests/Integration/`. Use small inline YINI inputs for individual parser rules and keep file fixtures in the internal smoke suite.

The public API lives in `src/`. Keep handwritten parser code in `src/Internal/` and use `task generate` to update `src/Internal/Generated/`.
