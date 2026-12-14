<?php

declare(strict_types=1);

namespace Ecommpay;

use Composer\InstalledVersions;

final class Version
{
    private const PACKAGE_NAME = 'ecommpay/sdk-php';

    public static function current(): ?string
    {
        if (
            class_exists(InstalledVersions::class)
            && InstalledVersions::isInstalled(self::PACKAGE_NAME)
        ) {
            return InstalledVersions::getPrettyVersion(self::PACKAGE_NAME);
        }
        return null;
    }
}
