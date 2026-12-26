# Repository instructions

Follow the YINI 1.0.0-RC.7 specification's mandatory rules first, PHP conventions second, and optional YINI guidance third. Keep code readable and compatible with PHP 8.3 and newer.

The grammar in `grammar/v1.0.0-rc.7` is a reference. Generated PHP belongs in `src/Internal/Generated` and is regenerated with `task generate`. Keep handwritten implementation outside that directory. Test behavior in both lenient and strict modes.

Read `skills/README.md` at the start of each task when it exists. If it points to another skills directory, inspect the immediate subfolders' `SKILL.md` files and follow relevant skills.

Use Composer and PSR-4 autoloading for PHP code. Keep classes in matching files, add `declare(strict_types=1)` to handwritten PHP, and follow PSR-12 conventions. The PHP type declaration is independent of YINI strict mode.

Run `task check` for project changes and `task test:smoke:shared` for parser or adapter changes. Use Arrange, Act, and Assert when writing behavior tests. Keep valid examples consistent with RC7 and label deliberately invalid examples.

^YINI ≡
