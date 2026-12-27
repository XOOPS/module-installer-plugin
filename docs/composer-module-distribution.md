# Distributing and installing XOOPS modules with Composer

This guide explains how to make a module for XOOPS 2.7 or 2.8 installable with Composer,
and how to set up a XOOPS site so that `composer require vendor/module` stages
the module into `htdocs/modules/`.

The mechanism is the [`xoops/module-installer-plugin`](https://github.com/XOOPS/module-installer-plugin)
Composer plugin, which registers a custom `xoops-module` package type and installs
those packages into the site's modules directory instead of `vendor/`.

## What this is — and what it is not

- **It is** an additive path for developers and scripted/CI deployments: a way to
  fetch a module (and its library dependencies) with one command and have it land
  in the right directory.
- **It is not** a replacement for the traditional admin-CP install. Composer only
  **stages the files**. A site administrator still installs and activates the
  module in **System → Modules**, exactly as with a ZIP upload. Most XOOPS site
  admins run on shared hosting without a CLI, so the ZIP/admin workflow remains
  the primary channel.

Requires **Composer 2** and **PHP 8.2+**. XOOPS 2.8 itself needs PHP 8.4.

## Two roles

Read the section that matches what you are doing:

- **Module author** — you publish a module and want it to be Composer-installable.
- **Site integrator** — you manage a XOOPS site and want to pull modules with
  Composer.

---

## Module author

A module becomes Composer-installable by declaring a single field in its
`composer.json`:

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

The `"type": "xoops-module"` is the only thing that couples the package to the
installer. You do **not** need to require the installer plugin here — the site
provides it (see *Site integrator* below). This keeps your module decoupled from
the plugin's release cadence and avoids forcing a plugin allow-list on every
consumer.

### The package name IS the install directory

The installer stages the package into `{xoops_modules}/{name-after-the-slash}`.
For example, `example/composerexample` installs to `htdocs/modules/composerexample`.
The last path segment becomes the module **dirname**, which XOOPS uses in table
prefixes, template names, and internal links. The installer refuses to give the same dirname to two different
Composer packages in a project.

Use a version-free name such as `example/composerexample` to preserve the module's
identity. Express the target core line with SemVer tags and the `min_xoops` field in
`xoops_version.php`:

```php
$modversion['min_xoops'] = '2.7.0';
$modversion['min_php']   = '8.2';
```

XOOPS does not refuse a module that asks for more than the site has. It shows both
values on the first page of the module's administration, and XOOPS 2.8 also warns
before the module is installed or updated. The administrator decides. Version
differentiation is metadata — never the name.

### Do not require the libraries of XOOPS

XOOPS ships XMF and, since 2.8, ModuleTools. Do not list `xoops/xmf` or
`xoops/moduletools` under `require`: Composer would put a second copy into the
`vendor` folder of the site, and the two can clash. Put them under `require-dev` if
your tests need them, and ask for the right core with `min_xoops`.

### Recommended naming

Use the canonical module dirname as the final segment of the Composer package
name. Publish the module under a vendor name you control.

---

## Site integrator (recommended: the site owns the plugin)

Treat the XOOPS site as a Composer project. Its root `composer.json` requires the
installer plugin once, tells it where the modules directory is, and allow-lists
it. Thereafter any `xoops-module` package installs to the right place — the module
itself does not need to require the plugin.

A site using the published installer can start with this `composer.json`:

```json
{
    "name": "example/my-xoops-site",
    "description": "A XOOPS site managed as a Composer project",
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

Then:

```bash
# from the site root (the directory containing this composer.json)
composer install
composer require vendor/module
```

Replace `vendor/module` with a module available from a configured repository.
For an offline walkthrough using a local sample, see [the bundled example](../README.md#running-the-bundled-example).

Notes:

- **`extra.xoops_modules`** is a path relative to the site `composer.json`. The
  example assumes the layout `<site>/htdocs/modules`. If your `composer.json`
  lives inside the web root, use `"modules"` instead. If the key is omitted, the
  plugin falls back to the legacy `xoops_modules_path` key, then to
  `./htdocs/modules`. The same fallback applies to empty or filesystem-root values.
- **`allow-plugins`** is mandatory on Composer 2.2+. Without the entry, Composer
  refuses to run the plugin (or prompts interactively). Allow it once at the site
  and every module install is friction-free.
- Run Composer from the **site root** so the relative `htdocs/modules` resolves.

---

## Alternative: module requires the plugin (standalone `composer require`)

A module can declare the installer plugin as a dependency so Composer brings it
in when installing that module:

```json
{
    "name": "example/composerexample",
    "type": "xoops-module",
    "require": {
        "php": ">=8.2",
        "xoops/module-installer-plugin": "^2.0"
    }
}
```

Trade-offs, and why this is **not** the default:

- Every consumer must still set `extra.xoops_modules` and allow-list the plugin,
  so it saves little over the site-owned approach.
- Every module inherits the plugin's PHP floor and release cadence.
- The plugin is pulled into the module's own `vendor/` during development, and
  each consumer hits the allow-plugins prompt for that module.

Prefer the site-owned model unless standalone one-command install is a workflow
you specifically need to promote.

---

## Caveats checklist

- Composer **stages only** — install/activate the module in the admin CP.
- Composer **2.2+** requires the plugin in `config.allow-plugins`.
- Run `composer` from the **site root**, or `extra.xoops_modules` will resolve
  against the wrong directory.
- The package name's last segment must equal the module **dirname**.
- Declare `min_xoops` / `min_php` in `xoops_version.php`. Composer does not know the
  version of XOOPS, and XOOPS warns but does not refuse.
- Do not require `xoops/xmf` or `xoops/moduletools`: XOOPS brings its own copy.
