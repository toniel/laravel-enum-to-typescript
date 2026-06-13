# Changelog

All notable changes to `laravel-enum-to-typescript` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.2.0] - 2026-06-13

### Added
- Support for Laravel 13 by allowing `illuminate/contracts`, `illuminate/console`, and `illuminate/support` `^13.0`.

## [0.1.0] - 2026-06-13

### Added
- Initial release.
- `typescript:transform-enum` Artisan command to convert PHP enums to TypeScript.
- Configurable source and destination directories.
- Filename case options (`PascalCase`, `kebab-case`).
- Output strategies: `single_file` and `multiple_files`.
- Support for Laravel 10, 11, and 12.

[0.2.0]: https://github.com/toniel/laravel-enum-to-typescript/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/toniel/laravel-enum-to-typescript/releases/tag/v0.1.0
