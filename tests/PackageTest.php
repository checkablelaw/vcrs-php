<?php

use Steddle\Vcrs\Vcrs;

/**
 * Path repositories for both packages, by default at the validator's version, and for opis and Seal as this package's
 * vendor holds them, so Composer installs offline what a tag publishes. The validator comes from `$repository`, a copy of the files
 * git holds: a path repository copies the folder whole, and this one's own vendor would load in place of the project's.
 *
 * @return list<array<string, mixed>>
 */
function packageRepositories(string $repository, string $validator = Vcrs::VERSION, string $standard = Vcrs::VERSION): array
{
    $vendor = dirname(__DIR__).'/vendor';
    $folders = ['checkablelaw/vcrs' => [standardFile(''), $standard], 'checkablelaw/vcrs-php' => [$repository, $validator]];

    foreach (json_decode(file_get_contents("{$vendor}/composer/installed.json"), true)['packages'] as $package) {
        if (str_starts_with($package['name'], 'opis/') || $package['name'] === 'steddle/seal') {
            $folders[$package['name']] = ["{$vendor}/composer/{$package['install-path']}", $package['version']];
        }
    }

    $repositories = [['packagist.org' => false]];

    foreach ($folders as $name => [$folder, $version]) {
        $repositories[] = ['type' => 'path', 'url' => $folder, 'options' => ['symlink' => false, 'versions' => [$name => $version]]];
    }

    return $repositories;
}

it('installs beside the standard it reads and checks the example, from a project that requires it and from a clone of its own repository', function (string $route) {
    $directory = sys_get_temp_dir().'/vcrs-package-'.bin2hex(random_bytes(4));
    $repository = "{$directory}-repository";

    try {
        exec('git -C '.escapeshellarg(dirname(__DIR__)).' ls-files -co --exclude-standard -z | rsync -a --from0 --files-from=- '.escapeshellarg(dirname(__DIR__)).' '.escapeshellarg($repository));

        if ($route === 'project') {
            mkdir($directory);
            $manifest = ['require' => ['checkablelaw/vcrs-php' => Vcrs::VERSION, 'checkablelaw/vcrs' => Vcrs::VERSION]];
            $bin = 'vendor/bin/vcrs';
        } else {
            exec('cp -R '.escapeshellarg($repository).' '.escapeshellarg($directory));
            $manifest = json_decode(file_get_contents("{$directory}/composer.json"), true);
            unset($manifest['require-dev']);
            $bin = 'bin/vcrs';
        }

        file_put_contents("{$directory}/composer.json", json_encode([...$manifest, 'repositories' => packageRepositories($repository)], JSON_UNESCAPED_SLASHES));

        exec('cd '.escapeshellarg($directory).' && COMPOSER_ROOT_VERSION='.Vcrs::VERSION.' composer install --no-interaction --no-progress 2>&1', $installed, $installStatus);
        expect($installStatus)->toBe(0, implode("\n", $installed));

        $templates = "{$directory}/vendor/checkablelaw/vcrs/templates";
        exec('cd '.escapeshellarg($directory)." && php {$bin} check {$templates}/register.json --records={$templates}/records.csv --expect={$templates}/expected.json 2>&1", $checked, $status);

        expect($status)->toBe(0, implode("\n", $checked));
    } finally {
        exec('rm -rf '.escapeshellarg($directory).' '.escapeshellarg($repository));
    }
})->with(['project', 'clone']);

it('installs from the draft branch of both packages, and Composer refuses dev-main and a mix', function (string $validator, string $standard, bool $installs) {
    $directory = sys_get_temp_dir().'/vcrs-pair-'.bin2hex(random_bytes(4));

    try {
        mkdir($directory);
        file_put_contents("{$directory}/composer.json", json_encode([
            'require' => ['checkablelaw/vcrs-php' => $validator, 'checkablelaw/vcrs' => $standard],
            'repositories' => packageRepositories(dirname(__DIR__), $validator, $standard),
        ], JSON_UNESCAPED_SLASHES));

        exec('cd '.escapeshellarg($directory).' && composer update --dry-run --no-interaction --no-progress 2>&1', $output, $status);

        expect($status)->toBe($installs ? 0 : 2, implode("\n", $output));
    } finally {
        exec('rm -rf '.escapeshellarg($directory));
    }
})->with([
    'the draft branch' => ['dev-draft-'.Vcrs::VERSION, 'dev-draft-'.Vcrs::VERSION, true],
    'dev-main' => ['dev-main', 'dev-main', false],
    'a draft validator on main\'s standard' => ['dev-draft-'.Vcrs::VERSION, 'dev-main', false],
    'main\'s validator on a draft standard' => ['dev-main', 'dev-draft-'.Vcrs::VERSION, false],
]);

it('requires the standard at its own version, which a tag gives both repositories', function () {
    $package = json_decode(file_get_contents(dirname(__DIR__).'/composer.json'), true);
    $standard = json_decode(file_get_contents(standardFile('composer.json')), true);

    expect($package['require'][$standard['name']])->toBe('self.version')
        ->and($package['license'])->toBe('Apache-2.0')
        ->and($standard['license'])->toBe('CC-BY-4.0');
});
