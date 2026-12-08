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

    /** @var array<string, string> Directory claims during this Composer command. */
    private array $moduleOwners = [];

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
     * @return string module installation path
     * @throws \RuntimeException If another package claims the module directory.
     */
    public function getInstallPath(PackageInterface $package): string
    {
        $name = $package->getName();
        $moduleId = basename($name);
        $owner = $this->conflictingOwner($name, $moduleId);
        if (null !== $owner) {
            throw new \RuntimeException(sprintf(
                'XOOPS module directory "%s" is claimed by both "%s" and "%s".',
                $moduleId,
                $owner,
                $name,
            ));
        }
        $this->moduleOwners[$moduleId] = $name;

        return $this->modulesPath() . '/' . $moduleId;
    }

    private function modulesPath(): string
    {
        $extra = $this->composer->getPackage()->getExtra();
        foreach (['xoops_modules', 'xoops_modules_path'] as $setting) {
            $path = $extra[$setting] ?? null;
            if (!is_string($path)) {
                continue;
            }
            $path = rtrim(trim($path), '/\\');
            if ('' !== $path && !preg_match('/^[a-z]:$/iD', $path)) {
                return $path;
            }
        }

        return self::DEFAULT_MODULES_PATH;
    }

    private function conflictingOwner(string $name, string $moduleId): ?string
    {
        $owner = $this->moduleOwners[$moduleId] ?? $name;
        if ($owner !== $name) {
            return $owner;
        }

        $packages = $this->composer->getRepositoryManager()->getLocalRepository()->getPackages();
        $locker = $this->composer->getLocker();
        if ($locker->isLocked()) {
            $packages = array_merge($packages, $locker->getLockedRepository(true)->getPackages());
        }
        foreach ($packages as $candidate) {
            if ($this->supports($candidate->getType())
                && $name !== $candidate->getName()
                && $moduleId === basename($candidate->getName())) {
                return $candidate->getName();
            }
        }

        return null;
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
