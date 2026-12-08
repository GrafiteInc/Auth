<?php

namespace Grafite\Auth\Tests;

use Grafite\Auth\Facades\GrafiteAuth;
use Grafite\Auth\GrafiteAuthServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

class RoutesTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [GrafiteAuthServiceProvider::class];
    }

    #[Test]
    public function it_registers_the_default_routes()
    {
        GrafiteAuth::routes();
        $this->refreshRoutes();

        foreach (['login', 'logout', 'register', 'password.request', 'password.email', 'password.reset', 'password.update'] as $name) {
            $this->assertTrue(Route::has($name), "Route [{$name}] is missing.");
        }

        // Verification is opt-in, as in laravel/ui.
        $this->assertFalse(Route::has('verification.notice'));
    }

    #[Test]
    public function it_can_toggle_route_groups()
    {
        GrafiteAuth::routes([
            'register' => false,
            'reset' => false,
            'confirm' => true,
            'verify' => true,
        ]);
        $this->refreshRoutes();

        $this->assertFalse(Route::has('register'));
        $this->assertFalse(Route::has('password.request'));
        $this->assertTrue(Route::has('password.confirm'));
        $this->assertTrue(Route::has('verification.notice'));
        $this->assertTrue(Route::has('verification.verify'));
        $this->assertTrue(Route::has('verification.resend'));
    }

    #[Test]
    public function it_applies_middleware_to_post_routes_only()
    {
        GrafiteAuth::routes(['confirm' => true], ['throttle:10,1']);
        $this->refreshRoutes();

        $routes = Route::getRoutes();

        $this->assertContains('throttle:10,1', $routes->match(Request::create('login', 'POST'))->middleware());
        $this->assertContains('throttle:10,1', $routes->getByName('password.email')->middleware());
        $this->assertContains('throttle:10,1', $routes->getByName('password.update')->middleware());
        $this->assertNotContains('throttle:10,1', $routes->getByName('login')->middleware());
    }

    protected function refreshRoutes()
    {
        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }
}
