![Grafite Auth](GrafiteAuth-banner.png)

**Auth** - A handy set of Auth tools for Laravel.

[![Build Status](https://github.com/GrafiteInc/Auth/actions/workflows/php-package-tests.yml/badge.svg?branch=main)](https://github.com/GrafiteInc/Auth/actions/workflows/php-package-tests.yml)
[![Maintainability](https://qlty.sh/badges/023fb157-8b66-4988-b296-7ad33304865a/maintainability.svg)](https://qlty.sh/gh/GrafiteInc/projects/Auth)
[![Packagist](https://img.shields.io/packagist/dt/grafite/Auth.svg)](https://packagist.org/packages/grafite/Auth)
[![license](https://img.shields.io/github/license/mashape/apistatus.svg)](https://packagist.org/packages/grafite/Auth)

Auth gives you the classic `laravel/ui` authentication backend (login, registration, password reset, password confirmation and email verification) without any frontend opinions. You get simple controllers and plain, unstyled Blade views that you own and can style however you like.

##### Author(s):
* [Matt Lantz](https://github.com/mlantz) ([@mattylantz](http://twitter.com/mattylantz), mattlantz at gmail dot com)

## Requirements

1. PHP 8.2+
2. Laravel 11, 12 or 13

## Compatibility and Support

| Laravel Version | Package Tag | Supported |
|-----------------|-------------|-----------|
| ^11.x - ^13.x | 1.x | yes |

### Installation

Start a new Laravel project:
```bash
composer create-project laravel/laravel your-project-name
```

Then add Auth:
```bash
composer require "grafite/auth"
```

Generate the scaffolding:
```bash
php artisan make:auth
```

This creates:

- the auth controllers in `app/Http/Controllers/Auth`
- `app/Http/Controllers/HomeController.php`
- views in `resources/views/auth`, `resources/views/home.blade.php` and `resources/views/layouts/app.blade.php`
- the auth routes, appended to `routes/web.php` (only once, even if you run the command again)

You will be asked before any existing view or `HomeController` is replaced, and existing auth controllers are skipped. Pass `--force` to overwrite everything.

To generate only the controllers, run `php artisan auth:controllers` (also accepts `--force`).

The password reset table (`password_reset_tokens`) is part of Laravel's default migrations, so no extra migration is needed.

### Routes

The routes are registered with:

```php
\Grafite\Auth\Facades\GrafiteAuth::routes([
    'login' => true,
    'logout' => true,
    'register' => true,
    'reset' => true,
    'confirm' => true,
    'verify' => true,
], $middleware = []);
```

Set any option to `false` to turn off that group of routes. The optional second argument is a list of middleware applied to the `POST` routes (login, register, password email/reset/confirm and verification resend), for example `['throttle:10,1']`.

### Email verification

To use the verification routes, your `User` model must implement `Illuminate\Contracts\Auth\MustVerifyEmail`. Then protect routes with the `verified` middleware.

### Security notes

- Login attempts are throttled per email + IP (5 per minute by default). Set `$maxAttempts` / `$decayMinutes` on `LoginController` to change this.
- Password reset link requests and password confirmations are rate limited (`throttle:6,1`) in the generated controllers.
- The "forgot password" form always returns the same response, whether or not the email belongs to an account, so it cannot be used to discover registered emails. Override `concealedResetLinkResponses()` in `ForgotPasswordController` (return `[]`) to get the `laravel/ui` behaviour back.

## Documentation

[https://documentation.grafite.ca/docs/utilities-auth](https://documentation.grafite.ca/docs/utilities-auth)

## License
Auth is open-sourced software licensed under the [MIT license](http://opensource.org/licenses/MIT)

### Bug Reporting and Feature Requests
Please add as many details as possible regarding submission of issues and feature requests

### Disclaimer
THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
