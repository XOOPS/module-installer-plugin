module-installer-plugin
=======================

This is a plugin for [Composer](https://getcomposer.org/) that allows XOOPS modules to be managed by Composer. It registers a custom `xoops-module` package type and stages those packages into a site's modules directory (`htdocs/modules/`) instead of `vendor/`. Managing XOOPS modules with Composer enables dependency management for modules, as modules can require other libraries, or even other modules.

This release targets **Composer 2** and **PHP 8.2+** (the XOOPS 2.7 line). For Composer 1 environments, use the `1.x` releases.

> Composer only **stages** the module files. Installation and configuration are still done in the XOOPS admin control panel. See [`docs/composer-module-distribution.md`](docs/composer-module-distribution.md) for the full workflow, the two wiring models, and naming conventions.

Making a module installable
----------------------------

A module opts in by declaring `"type": "xoops-module"` in its `composer.json`:

```json
{
    "name": "xoops/xwhoops",
    "type": "xoops-module",
    "description": "Whoops error handler for XOOPS 2.7",
    "license": "GPL-2.0-or-later",
    "require": {
        "php": ">=8.2"
    }
}
```

The package is installed into a subdirectory named for the part after the vendor
slash, so `xoops/xwhoops` installs to `htdocs/modules/xwhoops`. That segment
becomes the module **dirname** — keep it canonical, and do not encode a version
in it (name it `xoops/xwhoops`, not `xoops/xwhoops27`).

Setting up a site (recommended)
-------------------------------

Treat the XOOPS site as a Composer project. Its root `composer.json` requires this
plugin once, sets the modules path, and allow-lists the plugin — then any
`xoops-module` package installs to the right place. A minimal template is provided
in [`examples/site-composer.json`](examples/site-composer.json):

```json
{
    "require": {
        "xoops/module-installer-plugin": "^2.0",
        "xoops/xwhoops": "^1.0"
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
composer install                 # installs the plugin and any listed modules
composer require xoops/xwhoops   # add a module later -> htdocs/modules/xwhoops
```

The `extra.xoops_modules` path is relative to the site `composer.json`; normally
the XOOPS installer sets it during installation. If it is not set, the plugin
falls back to the legacy `xoops_modules_path` key, then to `./htdocs/modules`.
On Composer 2.2+, the `allow-plugins` entry is required.

Standalone installs
-------------------

If you want `composer require xoops/xwhoops` to work without first setting up the
site, a module may instead require the plugin itself (`"xoops/module-installer-plugin": "^2.0"`).
This couples the module to the plugin's PHP floor and is generally not
recommended — see the [guide](docs/composer-module-distribution.md#alternative-module-requires-the-plugin-standalone-composer-require)
for the trade-offs.
