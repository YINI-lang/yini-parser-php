# Changelog

## Unreleased

- Add unit tests for numeric boundaries, string escapes, and identifier decoding, with a dedicated `task test:unit` command.
- Add parser integration tests for lenient and strict rules, section nesting, diagnostic positions, and file read errors. `task check` runs both new suites alongside the internal smoke tests.

## v0.1.0

- First release targeting YINI 1.0.0-RC.7.
- Passed all 20 shared smoke cases in `yini-test-suite` 0.4.0rc1 on PHP 8.3, 8.4, 8.5, and 8.6.

---

^YINI ≡
