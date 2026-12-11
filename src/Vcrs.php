<?php

namespace Steddle\Vcrs;

use Composer\InstalledVersions;

final class Vcrs
{
    public const VERSION = '0.2.0-beta.2';

    /**
     * The standard's folder is where Composer put `checkablelaw/vcrs`. Without Composer it is where this repository's
     * path repository points, `../checkablelaw/vcrs`; `../vcrs` may still hold the standard as `steddle/vcrs`.
     */
    public static function standard(string $path): string
    {
        $root = class_exists(InstalledVersions::class) && InstalledVersions::isInstalled('checkablelaw/vcrs')
            ? InstalledVersions::getInstallPath('checkablelaw/vcrs')
            : dirname(__DIR__, 2).'/checkablelaw/vcrs';

        return "{$root}/{$path}";
    }
}
