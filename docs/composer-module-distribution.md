# Distributing and installing XOOPS 2.7 modules with Composer

This guide explains how to make a XOOPS 2.7 module installable with Composer,
and how to set up a XOOPS site so that `composer require xoops/<module>` stages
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

Requires **Composer 2** and **PHP 8.2+** (the XOOPS 2.7 line).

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
    "name": "xoops/xwhoops",
    "type": "xoops-module",
    "description": "Whoops error handler for XOOPS 2.7",
    "license": "GPL-2.0-or-later",
    "require": {
        "php": ">=8.2",
        "filp/whoops": "^2.16"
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
So `xoops/xwhoops` installs to `htdocs/modules/xwhoops`. The last path segment
becomes the module **dirname**, which XOOPS bakes into table prefixes, template
names, and internal links — so it must be your canonical dirname.

**Do not put a version in the name.** Name the package `xoops/xwhoops`, not
`xoops/xwhoops27`; the latter would force the dirname to `xwhoops27` and fork the
module's identity. Express the target core line with SemVer tags plus the
`min_xoops` field in `xoops_version.php`:

```php
$modversion['min_xoops'] = '2.7.0';
$modversion['min_php']   = '8.2';
```

XOOPS enforces those at activation time, so an incompatible build cannot be
activated even if it is fetched. Version differentiation is metadata — never the
name.

### Recommended naming

| Identifier        | Value                          | Notes                                   |
|-------------------|--------------------------------|-----------------------------------------|
| GitHub repo       | `XoopsModules27x/xwhoops`      | the `27x` org already signals the line  |
| Composer package  | `xoops/xwhoops`                | org-owned vendor; no version suffix     |
| Module dirname    | `xwhoops`                      | derived from the package name           |

Publishing under the org-owned `xoops/` vendor also cleanly separates a new 2.7
module from any legacy `geekwright/*` package of the same name.

---

## Site integrator (recommended: the site owns the plugin)

Treat the XOOPS site as a Composer project. Its root `composer.json` requires the
installer plugin once, tells it where the modules directory is, and allow-lists
it. Thereafter any `xoops-module` package installs to the right place — the module
itself does not need to require the plugin.

A minimal site `composer.json` (see [`examples/site-composer.json`](../examples/site-composer.json)):

```json
{
    "name": "example/my-xoops-site",
    "description": "A XOOPS 2.7 site managed as a Composer project",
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

Then:

```bash
# from the site root (the directory containing this composer.json)
composer install                 # installs the plugin + any listed modules
composer require xoops/xwhoops   # add another module later; lands in htdocs/modules/xwhoops
```

Notes:

- **`extra.xoops_modules`** is a path relative to the site `composer.json`. The
  example assumes the layout `<site>/htdocs/modules`. If your `composer.json`
  lives inside the web root, use `"modules"` instead. If the key is omitted, the
  plugin falls back to the legacy `xoops_modules_path` key, then to
  `./htdocs/modules`. The XOOPS 2.7 installer can write this value for you.
- **`allow-plugins`** is mandatory on Composer 2.2+. Without the entry, Composer
  refuses to run the plugin (or prompts interactively). Allow it once at the site
  and every module install is friction-free.
- Run Composer from the **site root** so the relative `htdocs/modules` resolves.

---

## Alternative: module requires the plugin (standalone `composer require`)

If you want `composer require xoops/xwhoops` to work in a bare directory without
first setting up the site, the module can require the plugin itself:

```json
{
    "name": "xoops/xwhoops",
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
- Declare `min_xoops` / `min_php` in `xoops_version.php` — Composer does not
  enforce core compatibility; XOOPS does.
