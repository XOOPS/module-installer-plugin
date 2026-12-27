module-installer-plugin
=======================

This is a plugin for [Composer](https://getcomposer.org/) that allows XOOPS modules to be managed by Composer. It registers a custom `xoops-module` package type and stages those packages into a site's modules directory (`htdocs/modules/`) instead of `vendor/`. Managing XOOPS modules with Composer enables dependency management for modules, as modules can require other libraries, or even other modules.

This release targets **Composer 2** and **PHP 8.2+**. That is the minimum of the plugin and of XOOPS 2.7; XOOPS 2.8 itself needs PHP 8.4. For Composer 1 environments, use the `1.x` releases.

> Composer only **stages** the module files. Installation and configuration are still done in the XOOPS admin control panel. See [`docs/composer-module-distribution.md`](docs/composer-module-distribution.md) for the full workflow, the two wiring models, and naming conventions.

Making a module installable
----------------------------

A module opts in by declaring `"type": "xoops-module"` in its `composer.json`:

```json
{
    "name": "example/composerexample",
    "type": "xoops-module",
    "description": "An example XOOPS module",
    "license": "GPL-2.0-or-later",
    "require": {
        "php": ">=8.2"
    }
}
```

Composer installs `example/composerexample` into `htdocs/modules/composerexample`.
The part after the vendor slash becomes the module **dirname**. Use the canonical
dirname without a version suffix. Each dirname can belong to only one Composer
package in a project.

Setting up a site (recommended)
-------------------------------

Treat the XOOPS site as a Composer project. Its root `composer.json` requires this
plugin once, sets the modules path, and allow-lists the plugin — then any
`xoops-module` package installs to the right place. A site that uses the published installer can start with:

```json
{
    "require": {
        "xoops/module-installer-plugin": "^2.0"
    },
    "extra": {
        "xoops_modules": "htdocs/modules"
    },
    "config": {
        "allow-plugins": {
            "xoops/module-installer-plugin": true
        }
    }
}
```

```bash
composer install
composer require vendor/module
```

Replace `vendor/module` with a module available from a configured Composer repository.

Set `extra.xoops_modules` in the site's root `composer.json` if the module directory
differs from `./htdocs/modules`. The plugin also accepts the legacy
`xoops_modules_path` setting.

An empty or root-only path falls back to the next configured path or the default.
On Composer 2.2+, the `allow-plugins` entry is required.

Running the bundled example
---------------------------

From a checkout named `module-installer-plugin`, create a sibling site directory.
The [example site manifest](examples/site-composer.json) uses this checkout and
its [sample module](examples/composerexample) as local repositories.

```bash
mkdir ../xoops-composer-demo
cp examples/site-composer.json ../xoops-composer-demo/composer.json
cd ../xoops-composer-demo
composer install
```

The sample lands in `htdocs/modules/composerexample`. If you rename the checkout,
adjust both repository paths in the copied manifest.

Standalone installs
-------------------

A module can bring in the installer when added with `composer require` by declaring
`"xoops/module-installer-plugin": "^2.0"` as a dependency.
This couples the module to the plugin's PHP floor and is generally not
recommended — see the [guide](docs/composer-module-distribution.md#alternative-module-requires-the-plugin-standalone-composer-require)
for the trade-offs.
