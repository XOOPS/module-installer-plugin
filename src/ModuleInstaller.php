<?php

declare(strict_types=1);

namespace Xoops\Composer;

use Composer\Installer\LibraryInstaller;
use Composer\Package\PackageInterface;

/**
 * Composer installer for XOOPS modules.
 *
 * Stages a "xoops-module" package into the site's modules directory, in a
 * subdirectory named for the package (the part after the vendor prefix).
 *
 * @category  Xoops\Composer
 * @package   module-installer-plugin
 * @author    Richard Griffith <richard@geekwright.com>
 * @copyright XOOPS Project (https://xoops.org)
 * @license   GPL-2.0-or-later
 * @link      https://github.com/XOOPS/module-installer-plugin
 */
class ModuleInstaller extends LibraryInstaller
{
    /**
     * Default modules directory, relative to the root composer.json.
     *
     * @var string
     */
    private const DEFAULT_MODULES_PATH = './htdocs/modules';

    /**
     * getInstallPath - resolve the install directory for a module package.
     *
     * The base directory defaults to {@see self::DEFAULT_MODULES_PATH} and may
     * be overridden by the root package's "extra" configuration. Both the
     * documented "xoops_modules" key and the legacy "xoops_modules_path" key
     * are honoured, with "xoops_modules" taking precedence.
     *
     * @param PackageInterface $package package being installed
     *
     * @return string install path relative to composer.json
     */
    public function getInstallPath(PackageInterface $package): string
    {
        $parts    = explode('/', $package->getName());
        $moduleId = end($parts);

        $extra    = $this->composer->getPackage()->getExtra();
        $basePath = self::DEFAULT_MODULES_PATH;
        if (isset($extra['xoops_modules']) && is_string($extra['xoops_modules'])) {
            $basePath = $extra['xoops_modules'];
        } elseif (isset($extra['xoops_modules_path']) && is_string($extra['xoops_modules_path'])) {
            $basePath = $extra['xoops_modules_path'];
        }

        return rtrim($basePath, '/') . '/' . $moduleId;
    }

    /**
     * supports - determine if this installer handles a given package type.
     *
     * Composer 2.0 and 2.2 declare the parent parameter without a type.
     *
     * @param string $packageType package type name
     *
     * @return bool true if packageType is "xoops-module"
     */
    public function supports($packageType): bool
    {
        return 'xoops-module' === $packageType;
    }
}
