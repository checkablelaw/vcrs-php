<picture>
  <source media="(prefers-color-scheme: dark)" srcset="art/readme-banner-dark.png">
  <img src="art/readme-banner-light.png" alt="VCRS for PHP: validate a claimant register against VCRS." width="1600">
</picture>

# VCRS for PHP

The reference PHP validator of the [Verified Claimant Register Standard](https://vcrs.org).

VCRS for PHP (`checkablelaw/vcrs-php`) implements VCRS 0.2.0-beta.2 and is a pre-release, under the Apache License 2.0.

## What it checks

It grades every record of a facts export by the rules of the core's section 4, measures coverage at each grade, computes the snapshot root, each record's inclusion proof and the manifest, reports the findings of section 11.6, and drafts the conformance statement. It reads the annexes and the schemas from [checkablelaw/vcrs](https://github.com/checkablelaw/vcrs), the standard at the same version, and takes its fingerprints and canonical JSON from [steddle/seal](https://github.com/steddle/seal), Steddle's PHP library for [Seal](https://github.com/checkablelaw/seal).

## Install

A validator implements one version of the standard and checks an export that names it. Install it at the version the export names, with the standard beside it:

```bash
composer require checkablelaw/vcrs-php:{version} checkablelaw/vcrs:{version}
```

Every version so far is a pre-release, and Composer installs the standard's pre-release only when it is named as well. The validator needs PHP 8.3 or later, with mbstring. It still requires [steddle/seal](https://packagist.org/packages/steddle/seal), Steddle's PHP library for Seal, from Packagist.

## Use

```bash
vendor/bin/vcrs check register.json --records=records.csv
```

`vendor/bin/vcrs` without a command lists the commands and the exit codes. The standard's `templates/` hold an example to run it on: `register.json` with `records.csv`, the same register as one file in `export.json`, and `expected.json`, which states every outcome `--expect` checks.

## Check it

Two checkers check a register against VCRS, and either one is enough: this validator, and `check register` in [Checkable CLI](https://github.com/checkablelaw/checkable-cli). Neither needs the other, and neither needs Steddle. They were written apart, and they print the same lines on the example register in the standard's `templates/`. If they disagree, open an issue: a disagreement is a bug in one of them or a gap in the text.

The tests run against the standard's folder, so clone this repository as `vcrs-php` beside a folder `checkablelaw` that holds the standard's repository as `vcrs`. In `vcrs-php`, `composer install` takes the standard from `../checkablelaw/vcrs` and steddle/seal from Packagist, and `vendor/bin/pest` runs the suite. It needs Python 3 for the second implementation in `tests/independent/`.

## Versions

Each version of VCRS for PHP implements the version of VCRS with the same number. It continues [`steddle/vcrs-php`](https://github.com/steddle/vcrs-php) under a new name and licence: versions up to v0.2.0-beta.1 stay there, under the MIT licence they were published with.

## Changelog

See [the changelog](CHANGELOG.md).

## Contributing

[CONTRIBUTING.md](CONTRIBUTING.md) says how to comment and propose a change, [SECURITY.md](SECURITY.md) how to report a vulnerability, [CONTRIBUTORS.md](CONTRIBUTORS.md) who has worked on it, and [Checkable Law's governance](https://github.com/checkablelaw/.github/blob/main/GOVERNANCE.md) who decides and how versions change. Comments on the standard go to [checkablelaw/vcrs](https://github.com/checkablelaw/vcrs/issues) as issues.

## Part of Checkable Law

[Checkable Law](https://checkablelaw.org) publishes open standards and tools for legal claims that anyone can check: each standard publishes its text and its test vectors, so anyone can run the check again.

Standards:

- [VCRS](https://vcrs.org): how a claimant register shows who stands behind a collective action. Source: [checkablelaw/vcrs](https://github.com/checkablelaw/vcrs).
- [VLRS](https://vlrs.org): checkable citations of law, and references resolved against a date. Source: [checkablelaw/vlrs](https://github.com/checkablelaw/vlrs).
- [Seal](https://github.com/checkablelaw/seal): the fingerprint, canonical JSON and statement that VCRS and VLRS rest on.

Tools:

- [Checkable CLI](https://github.com/checkablelaw/checkable-cli): `check`, one binary that checks law against VLRS, registers against VCRS and seals against Seal.
- [VCRS for PHP](https://github.com/checkablelaw/vcrs-php) (this repository): the PHP validator for VCRS.

## Licence

The validator is under the Apache License 2.0 (see [LICENSE](LICENSE) and [NOTICE](NOTICE)), the standard under CC BY 4.0.
