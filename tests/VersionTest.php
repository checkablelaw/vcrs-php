<?php

use Steddle\Vcrs\Vcrs;

it('names the version the validator implements wherever the standard names a version or its address', function () {
    $named = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(standardFile(''), FilesystemIterator::SKIP_DOTS)) as $file) {
        if (preg_match('#^(releases|jurisdictions|\.git)/#', substr($file->getPathname(), strlen(standardFile(''))))) {
            continue;
        }

        preg_match_all('#(?:VCRS |checkablelaw\.org/standards/vcrs/v/)(\d+\.\d+\.\d+(?:-[0-9A-Za-z]+(?:\.[0-9A-Za-z]+)*)?)#', file_get_contents($file->getPathname()), $versions);

        if ($versions[1] !== []) {
            $named[substr($file->getPathname(), strlen(standardFile('')))] = array_unique($versions[1]);
        }
    }

    expect(array_keys($named))->toContain('core.md', 'README.md', 'annexes/_template.md', 'annexes/nl.md', 'annexes/pt.md', 'templates/conformance-statement.md', 'schema/export.schema.json', 'schema/record.schema.json', 'schema/conformance.schema.json');

    // While the folder holds a draft, the README may cite the latest release instead.
    $releases = array_map('basename', glob(standardFile('releases/*'), GLOB_ONLYDIR));
    usort($releases, 'version_compare');

    expect($named['README.md'])->toHaveCount(1)
        ->and(reset($named['README.md']))->toBeIn([Vcrs::VERSION, end($releases)], "README.md cites neither the folder's version nor the latest release.");
    unset($named['README.md']);

    // A released folder never changes, so its README has to cite that release.
    if (in_array(Vcrs::VERSION, $releases, true)) {
        expect(file_get_contents(standardFile('releases/'.Vcrs::VERSION.'/README.md')))->toContain("'VCRS ".Vcrs::VERSION.', core', 'checkablelaw.org/standards/vcrs/v/'.Vcrs::VERSION.'>');
    }

    foreach ($named as $path => $versions) {
        expect(array_values($versions))->toBe([Vcrs::VERSION], "{$path} names another version than the validator's.");
    }
});

it('names the standard by its checkablelaw.org address and no longer by vcrs.org', function () {
    $old = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(standardFile(''), FilesystemIterator::SKIP_DOTS)) as $file) {
        $path = substr($file->getPathname(), strlen(standardFile('')));

        // Released folders never change, and core 13 and the changelog say what becomes of the old address.
        if (preg_match('#^(releases/|\.git/|CHANGELOG\.md$|core\.md$)#', $path)) {
            continue;
        }

        if (str_contains(file_get_contents($file->getPathname()), 'vcrs.org')) {
            $old[] = $path;
        }
    }

    expect($old)->toBe([]);
});

it('links core 13 to the draft until the version is released, and to its own address from then on', function () {
    $core = file_get_contents(standardFile('core.md'));
    $draft = 'https://checkablelaw.org/standards/vcrs/draft/core';
    $own = 'https://checkablelaw.org/standards/vcrs/v/'.Vcrs::VERSION;

    [$linked, $absent] = is_dir(standardFile('releases/'.Vcrs::VERSION)) ? [$own, $draft] : [$draft, $own];

    expect($core)->toContain("<{$linked}>", "{$linked}#4.6")->not->toContain($absent);
});

it('gives every schema the address the validator resolves it at', function (string $schema) {
    expect(json_decode(file_get_contents(standardFile("schema/{$schema}.schema.json")), true)['$id'])
        ->toBe('https://checkablelaw.org/standards/vcrs/schema/'.Vcrs::VERSION."/{$schema}.schema.json");
})->with(['export', 'record', 'conformance']);

it('requires the version in an export and a statement, and the example register states it', function () {
    expect(json_decode(file_get_contents(standardFile('schema/export.schema.json')), true)['properties']['vcrs']['const'])->toBe(Vcrs::VERSION)
        ->and(json_decode(file_get_contents(standardFile('schema/conformance.schema.json')), true)['properties']['vcrs']['const'])->toBe(Vcrs::VERSION)
        ->and(json_decode(file_get_contents(template('register.json')), true)['vcrs'])->toBe(Vcrs::VERSION);
});
