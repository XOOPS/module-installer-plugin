# Changelog

All notable changes to `xoops/module-installer-plugin` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- Skip empty or filesystem-root installation path overrides.
- Reject conflicting Composer packages that claim the same XOOPS module dirname.
- Use local repositories and a bundled module in the runnable site example.
- Load on older Composer 2 releases whose installer interface has an untyped
  package-type parameter.
- Declare that the plugin changes install paths so Composer can activate it
  before resolving package destinations.

## [2.0.0] - 2026-07-02

Port to the Composer 2 plugin API. This is a breaking release: Composer 1 is no
longer supported. For Composer 1 environments, continue to use the `1.x` releases.

### Changed
- **BREAKING:** Require Composer 2 (`composer-plugin-api: ^2.0`). Under Composer 2
  the previous `^1.0` constraint prevented the plugin from loading at all.
- Require PHP 8.2 or later (the XOOPS 2.7 line).
- Correct the license metadata to `GPL-2.0-or-later` to match the bundled
  `LICENSE` file (`composer.json` previously declared `MIT`).
- Refresh the README for Composer 2 / PHP 8.2 and the `^2.0` require line.

### Added
- Implement the `deactivate()` and `uninstall()` methods now required by
  Composer 2's `PluginInterface`; without them plugin loading is a fatal
  "must implement" error. `deactivate()` unregisters the installer.
- Return type declarations (`getInstallPath(): string`, `supports(): bool`) and
  `declare(strict_types=1)` throughout.
- `docs/composer-module-distribution.md` — a guide covering the site-owned and
  standalone wiring models, module-author setup, and naming conventions.
- `examples/site-composer.json` — a template for running a XOOPS 2.7 site as a
  Composer project.

### Fixed
- The install-path override now reads the documented `extra.xoops_modules` key.
  Earlier releases read an undocumented `xoops_modules_path` key, so the
  documented override silently had no effect. The legacy `xoops_modules_path`
  key is still honoured as a fallback, then `./htdocs/modules`.

## [1.1.0] - 2019-02-20

### Changed
- Adjust install paths for the new XoopsCore directory structure.

## [1.0.2] - 2016-03-25

## [1.0.1] - 2015-06-11

## [1.0.0] - 2014-07-09

### Added
- Initial release: install XOOPS packages of type `xoops-module` via Composer,
  staging each into the site's modules directory.

[2.0.0]: https://github.com/XOOPS/module-installer-plugin/compare/v1.1.0...v2.0.0
[1.1.0]: https://github.com/XOOPS/module-installer-plugin/compare/v1.0.2...v1.1.0
[1.0.2]: https://github.com/XOOPS/module-installer-plugin/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/XOOPS/module-installer-plugin/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/XOOPS/module-installer-plugin/releases/tag/v1.0.0
