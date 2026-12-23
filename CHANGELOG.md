# Change Log - Grafite Auth
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).
----

## [v1.4.3] - 2026-12-23

### Fix
- require patched phpunit releases

## [v1.4.2] - 2026-12-23

### Fix
- require patched pint and phpunit releases

## [v1.4.1] - 2026-12-08

### Chore
- drop Laravel 11 support

## [Unreleased]

### Removed
- Laravel 11 support (end of life; every release now has open security advisories, which Composer blocks). Laravel 11 apps can stay on v1.4.0.

### Chore
- CI runs PHP 8.2–8.4 against Laravel 12 and 13

## [v1.4.0] - 2026-12-08

### Feature
- harden generated auth scaffolding

## [Unreleased]

### Security
- Forgot-password no longer reveals whether an email has an account (unknown emails and per-user broker throttling get the standard "link sent" response)
- Rate limit password reset link requests and password confirmation in the generated controllers
- Add `guest` middleware to the forgot/reset password controllers
- Password confirmation uses the default guard instead of a hardcoded `web` guard

### Fixed
- `make:auth` no longer appends duplicate routes when run more than once
- `auth:controllers` no longer silently overwrites existing controllers (use `--force`)
- Removed the obsolete `password_resets` migration (Laravel 11+ ships `password_reset_tokens`)
- Layout uses Vite instead of Mix-era `js/app.js` / `css/app.css` assets
- Broken markup in the confirm password view; leftover Bootstrap classes in views
- Home view shows the email verified message

### Chore
- README updated for current requirements and usage
- CI runs PHP 8.2–8.4 against Laravel 11, 12 and 13
- PHPUnit 11 and 12 support; tests for password reset, confirmation, verification, routes and commands

## [v1.3.0] - 2026-11-02

### Feat(auth)
- update stubs for Laravel 12 compatibility

## [v1.2.0] - 2026-04-07

### Feature
- version updates

### Chore
- Update readme.md

## [v1.1.3] - 2025-05-31

### Chore
- update readme
- update readme & tests

## [v1.1.2] - 2025-05-05

### Fixed
- Some minor updates

## [v1.1.1] - 2024-08-27

### Fixed
- Minor issue with logout

## [v1.1.0] - 2024-03-12

### Added
- Support for Laravel 11

## [v1.0.3] - 2023-08-03

### Added
- Ability to set middleware on Post Routes

## [v1.0.2] - 2023-06-09

### Added
- Password rules

## [v1.0.1] - 2023-04-25

### Fixed
- Issue with name changes

## [v1.0.0] - 2023-04-25
