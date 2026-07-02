<?php

declare(strict_types=1);

namespace Xoops\Composer;

use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;

/**
 * Composer plugin for the XOOPS module installer.
 *
 * Registers a custom installer for packages of type "xoops-module" so that
 * Composer stages them into the site's modules directory.
 *
 * @category  Xoops\Composer
 * @package   module-installer-plugin
 * @author    Richard Griffith <richard@geekwright.com>
 * @copyright XOOPS Project (https://xoops.org)
 * @license   GPL-2.0-or-later
 * @link      https://github.com/XOOPS/module-installer-plugin
 */
class ModuleInstallerPlugin implements PluginInterface
{
    /**
     * The installer instance registered with Composer.
     *
     * @var ModuleInstaller|null
     */
    private ?ModuleInstaller $installer = null;

    /**
     * activate - register our installer with Composer.
     *
     * @param Composer    $composer composer instance
     * @param IOInterface $io       composer i/o
     *
     * @return void
     */
    public function activate(Composer $composer, IOInterface $io): void
    {
        $this->installer = new ModuleInstaller($io, $composer);
        $composer->getInstallationManager()->addInstaller($this->installer);
    }

    /**
     * deactivate - remove our installer when the plugin is deactivated.
     *
     * @param Composer    $composer composer instance
     * @param IOInterface $io       composer i/o
     *
     * @return void
     */
    public function deactivate(Composer $composer, IOInterface $io): void
    {
        if (null !== $this->installer) {
            $composer->getInstallationManager()->removeInstaller($this->installer);
            $this->installer = null;
        }
    }

    /**
     * uninstall - nothing to clean up when the plugin is uninstalled.
     *
     * @param Composer    $composer composer instance
     * @param IOInterface $io       composer i/o
     *
     * @return void
     */
    public function uninstall(Composer $composer, IOInterface $io): void
    {
    }
}
