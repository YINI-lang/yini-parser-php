# Maintainer documentation

This parser targets YINI 1.0.0-RC.7 with the grammar in `grammar/v1.0.0-rc.7/`. The generator is ANTLR 4.13.2, and Composer locks the matching PHP runtime. The shared suite is pinned to `yini-test-suite==0.4.0rc1`.

---

## Update the grammar and generator

For a grammar update, confirm the specification revision, refresh the grammar from its authoritative source, and retain its license and attribution. Update the shared suite pin alongside a change in the target revision.

For an ANTLR update, verify that the PHP target and runtime work together. Run `task generate` and review the generated files alongside any changes to the handwritten visitor and validation.

---

## Prepare a release

1. Choose the next package version and prepare release notes. Include the supported PHP versions, the YINI specification revision, and any changes that affect users. Composer reads the package version from the Git tag.
2. Run `task check` and `task test:smoke:shared`. Confirm that the GitHub Actions build and shared smoke tests pass on the commit you plan to release. The shared workflow runs on PHP 8.3, 8.4, 8.5, and 8.6.
3. Check that the Composer archive includes the PHP sources, generated parser, and license notices. Run the README example or the basic PHP demo against an installation of the package.

---

## Tag and release on GitHub

1. Start from the tested commit on `main` and check that your working tree is clean. For the first release, the tag is `v0.1.0`. Substitute your chosen version for later releases.
2. Create and push an annotated tag. If the tag already exists locally, confirm it points to the tested commit and run only the push command.

   ```sh
   git tag -a v0.1.0 -m "yini-parser-php 0.1.0"
   git push origin v0.1.0
   ```

3. In the public GitHub repository, open **Releases**, choose **Draft a new release**, and select the tag you pushed. Add a title and the release notes, then publish the release.
4. If a published release needs a fix, make a new release with a new version and tag. Keep the existing tag on its original commit.

---

## Publish on Packagist

1. For the first public release, sign in to [Packagist](https://packagist.org/) and open [Submit](https://packagist.org/packages/submit). Enter `https://github.com/YINI-lang/yini-parser-php`, check that the package name is `yini-lang/yini-parser-php`, and submit it.
2. Confirm that the package page lists version `0.1.0` from the Git tag. Set up [Packagist's GitHub integration](https://packagist.org/about#how-to-update-packages) so future pushed tags are indexed automatically. For later releases, verify the new version on the existing package page.
3. In a new empty directory, install the exact version through Composer with its default package sources.

   ```sh
   composer require yini-lang/yini-parser-php:0.1.0
   ```

4. Load a sample YINI file with the installed package. If the PHP demo uses a temporary repository entry for local or private testing, switch it to the Packagist package and verify it again with a clean Composer install.
