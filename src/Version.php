<?php

declare(strict_types=1);

namespace Ecommpay;

use Composer\InstalledVersions;

final class Version
{
    /**
     * Updated automatically by the CI script during the release process.
     * Used as a fallback when the Composer runtime is unavailable.
     */
    private const FALLBACK_VERSION = '1.0.0';

    private const PACKAGE_NAME = 'ecommpay/sdk-php';

    public static function current(): string
    {
        if (
            class_exists(InstalledVersions::class)
            && InstalledVersions::isInstalled(self::PACKAGE_NAME)
        ) {
            $version = InstalledVersions::getPrettyVersion(self::PACKAGE_NAME);
            if ($version !== null) {
                return $version;
            }
        }

        return self::FALLBACK_VERSION;
    }
}
