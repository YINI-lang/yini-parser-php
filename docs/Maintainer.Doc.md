# Maintainer documentation

This parser targets YINI 1.0.0-RC.7 with the grammar in `grammar/v1.0.0-rc.7/`. The generator is ANTLR 4.13.2, and Composer locks the matching PHP runtime. The shared suite is pinned to `yini-test-suite==0.4.0rc1`.

1. For a grammar update, confirm the specification revision, refresh the grammar from its authoritative source, and retain its license and attribution. Update the shared suite pin alongside a change in the target revision.
2. For an ANTLR update, verify that the PHP target and runtime work together. Run `task generate` and review the generated files separately from changes to the handwritten visitor and validation.
3. Before releasing, run `task check` and `task test:smoke:shared`. Check the shared suite results on PHP 8.3, 8.4, 8.5, and 8.6. Document the compatibility and test coverage the release has verified.
4. Inspect the Composer archive for the autoloadable PHP sources, generated parser, and license notices. Use the same loading example documented in the README to verify an installation from the release.
