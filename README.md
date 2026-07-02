module-installer-plugin
=======================

This is a plugin for [Composer](https://getcomposer.org/) that allows XOOPS modules to be managed by Composer. Managing XOOPS modules with Composer enables dependency management for modules, as modules can require other libraries, or even other modules.

This release targets **Composer 2** and **PHP 8.2+** (the XOOPS 2.7 line). For Composer 1 environments, use the `1.x` releases.

To use this plugin, your module should include a type property of **"xoops-module"** in its `composer.json`, and it should require **"xoops/module-installer-plugin"** as in the following example.

```json
    {
        "name": "geekwright/dummy",
        "type": "xoops-module",
        "description": "XOOPS dummy module for testing",
        "require": {
            "xoops/module-installer-plugin": "^2.0"
        }
    }
```

The package contents will be installed in the modules directory, in a subdirectory of the same name as the module package. See [geekwright/dummy](https://github.com/geekwright/dummy) for a simple example of a module enabled for composer management.

The `composer.json` of the main xoops-library package needs to set the filesystem path to the XOOPS modules directory in the "extra" property as shown here:

```json
    "extra": {
        "xoops_modules": "/home/user/htdocs/modules"
    }
```

Normally, the XOOPS installer will have adjusted this setting during installation. If the `xoops_modules` key is not set, the plugin falls back to the legacy `xoops_modules_path` key, and finally to `./htdocs/modules` relative to the root `composer.json`.

The composer install process only makes the module available to XOOPS. Traditional module installation and configuration are still accomplished in the XOOPS system administration area.
