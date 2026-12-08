# Changelog

All notable changes to this package are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package
follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0]

Runs on Sylius 2. Sylius 1.14 stays on 1.x. See [UPGRADE-2.0.md](UPGRADE-2.0.md).

### Changed

- Requires Sylius `^2.0.4` and Symfony `^6.4`, `^7.1` or `^8.0`.
- The admin pages are rewritten for the Sylius 2 admin and built from Twig hooks.
- The survey pages use Bootstrap 5 markup.
- The email and the survey pages default to the Sylius 2 layouts.
- `Survey` stores its dates as `\DateTime`, which DBAL 4 requires.
- New channel configurations are created with their locales set.

### Removed

- Support for Sylius 1.x.

## [1.0.0]

First public release.

[2.0.0]: https://github.com/Cyfrowe-pl/sylius-nps-plugin/releases/tag/v2.0.0
[1.0.0]: https://github.com/Cyfrowe-pl/sylius-nps-plugin/releases/tag/v1.0.0
