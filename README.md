<img src=".github/assets/header.webp" width="840" alt="VCRS for PHP">

# VCRS for PHP

The reference PHP validator of the [Verified Claimant Register Standard](https://checkablelaw.org/standards/vcrs).

It grades the records of a claimant register, measures coverage and computes the snapshot root and the manifest, from the command line or from your own code. It is a pre-release and implements the VCRS 0.2.0-beta.2 draft.

## Install

You need PHP 8.4 or later with mbstring. Name the standard as well, because Composer installs a development version of a dependency only when you ask for it:

```sh
composer require checkablelaw/vcrs-php:dev-draft-0.2.0-beta.2 checkablelaw/vcrs:dev-draft-0.2.0-beta.2
```

Neither package has a tagged release under this name, so this installs both from their branch for the 0.2.0-beta.2 draft. Use the same branch for both: Composer refuses a mix, and it refuses this standard beside a validator from `dev-main`. Commit your `composer.lock`, so every install uses the same commit.

The validator takes its fingerprints and canonical JSON from [steddle/seal](https://packagist.org/packages/steddle/seal), which Composer installs with it.

## Use

Check the fictional register that comes with the standard:

```sh
vendor/bin/vcrs check vendor/checkablelaw/vcrs/templates/register.json --records=vendor/checkablelaw/vcrs/templates/records.csv
```

The report ends with:

```text
Export conditions met for: Verified
The auditor's check, regeneration before each hearing and the representative's control are for the statement to attest.
```

The first line covers what a program can read from the export. It doesn't show that the register meets a level.

[VCRS for PHP](https://checkablelaw.org/docs/vcrs-php) covers the exit codes and checking from your own code. The PHP namespace is `Steddle\Vcrs`.

[Checkable CLI](https://github.com/checkablelaw/cli) checks the same export and was written apart. [Its comparison](https://github.com/checkablelaw/cli/blob/main/docs/comparison.md) lists the known differences. If you find another, open an issue, unless a check passes where it should fail: [report that privately](#security).

## Test

The suite needs PHP 8.4 or later, Composer, Python 3 and `rsync`. It reads the standard from a folder beside this one, on the branch of the same name:

```sh
git clone -b draft-0.2.0-beta.2 https://github.com/checkablelaw/vcrs checkablelaw/vcrs
git clone -b draft-0.2.0-beta.2 https://github.com/checkablelaw/vcrs-php
cd vcrs-php
composer install
vendor/bin/pest
```

## Versions

[The changelog](CHANGELOG.md) lists what changed. Versions up to v0.2.0-beta.1 are [`steddle/vcrs-php`](https://github.com/steddle/vcrs-php), under the MIT licence they were published with.

## Contributing

[The contributing guide](CONTRIBUTING.md) says how to propose a change. Comments on the standard go to [checkablelaw/vcrs](https://github.com/checkablelaw/vcrs/issues). [CONTRIBUTORS.md](CONTRIBUTORS.md) names who has worked on it.

## Security

If a check passes where it should fail, report it privately, as [the security policy](SECURITY.md) says. Never put a real export in a report or an issue.

## Licence

The validator is under the Apache License 2.0. See [the licence](LICENSE) and [the notice](NOTICE). The standard is under CC BY 4.0. [A separate notice](.github/assets/NOTICE.md) covers the names in `.github/assets`.

## Part of Checkable Law

VCRS for PHP checks a register against VCRS. Checkable CLI does the same without PHP, and SEAL defines the fingerprints both use:

<a href="https://github.com/checkablelaw/vcrs"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/wordmark-vcrs-dark.png"><img src=".github/assets/wordmark-vcrs-light.png" height="50" alt="VCRS"></picture></a>
<a href="https://github.com/checkablelaw/cli"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/wordmark-cli-dark.png"><img src=".github/assets/wordmark-cli-light.png" height="50" alt="Checkable CLI"></picture></a>
<a href="https://github.com/checkablelaw/seal"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/wordmark-seal-dark.png"><img src=".github/assets/wordmark-seal-light.png" height="50" alt="SEAL"></picture></a>

[Read the guides](https://checkablelaw.org/docs) or see [all standards and tools](https://github.com/checkablelaw).
