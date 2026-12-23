# Changelog

This file starts after v0.2.0-beta.1. Earlier versions were published as `steddle/vcrs-php`, and their tags and history stay in [that repository](https://github.com/steddle/vcrs-php).

## [Unreleased]

**Changed**
- The validator continues `steddle/vcrs-php` in a new repository at Checkable Law, as the Composer package `checkablelaw/vcrs-php`, under a new licence. Versions up to v0.2.0-beta.1 stay at `steddle/vcrs-php`, under MIT. Its PHP namespace is still `Steddle\Vcrs`; it becomes `CheckableLaw\Vcrs` in a later version, together with the site that uses it.
- The validator implements VCRS 0.2.0-beta.2.
- It resolves the schemas at the standard's address, `https://checkablelaw.org/standards/vcrs/schema/0.2.0-beta.2/`, in place of vcrs.org. It requires `checkablelaw/vcrs-schemas` ^2.0, which the standard provides from the commit that names that address, so Composer refuses an earlier copy. Its output does not change.
- Until the release, install both packages from their branch `draft-0.2.0-beta.2`. The standard refuses every validator from `dev-main`, because an earlier one stops with exit code 70 on the new schemas. A project that requires `dev-main` keeps its lock file's versions until it requires the draft branch for both.
- The validator needs PHP 8.4 or later. PHP 8.3 is no longer supported.
- Its display name is VCRS for PHP. The repository, the Composer package `checkablelaw/vcrs-php`, the namespace and every command stay as they are. The README's header is `.github/assets/header.webp`, and `.github/assets/NOTICE.md` says who holds the names in it.
- The README follows the form every Checkable Law README shares. It installs the draft, runs the example register and links to the guides at checkablelaw.org/docs.
- It requires the standard as `checkablelaw/vcrs`, its new package name, in place of `steddle/vcrs`.
- The code is under the Apache License 2.0, with a NOTICE: 'Copyright 2026 The Checkable Law contributors'. Versions published before this one stay under the MIT licence they were published with.

**Added**
- `CHANGELOG.md`, `CONTRIBUTORS.md`, `CONTRIBUTING.md` and `SECURITY.md`.
- Links: the README to steddle/seal, Seal and `check register`, and a 'Part of Checkable Law' section; CONTRIBUTORS to Steddle. `composer.json` has `support`, and its `homepage` is this repository. The README says it requires steddle/seal from Packagist.
- A GitHub workflow that runs the suite on PHP 8.4 and 8.5, with the standard cloned beside it at the commit it implements, and Dependabot for the workflow's actions and Composer.
