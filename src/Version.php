<?php

declare(strict_types=1);

namespace Ecommpay;

use Composer\InstalledVersions;

final class Version
{
    private const PACKAGE_NAME = 'ecommpay/sdk-php';

    /**
     * Returns the currently installed package version.
     * If the package was installed using a branch name rather than a tag, the method returns null.
     * The v prefix is also stripped from the tag to return a clean SemVer version.
     *
     * @return string|null
     */
    public static function current(): ?string
    {
        if (
            class_exists(InstalledVersions::class)
            && InstalledVersions::isInstalled(self::PACKAGE_NAME)
        ) {
            $version = InstalledVersions::getPrettyVersion(self::PACKAGE_NAME);
            if ($version === null || preg_match('/^v?\d+\.\d+\.\d+$/', $version) !== 1) {
                return null;
            }
            return preg_replace('/^v/', '', $version);
        }
        return null;
    }
}
