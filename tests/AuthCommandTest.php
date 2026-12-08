<?php

namespace Grafite\Auth\Tests;

use Grafite\Auth\GrafiteAuthServiceProvider;
use Illuminate\Filesystem\Filesystem;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

class AuthCommandTest extends TestCase
{
    protected string $sandbox;

    protected function getPackageProviders($app)
    {
        return [GrafiteAuthServiceProvider::class];
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Run the generators against a throwaway application skeleton.
        $this->sandbox = sys_get_temp_dir().'/grafite-auth-'.bin2hex(random_bytes(6));

        $files = new Filesystem;
        $files->ensureDirectoryExists($this->sandbox.'/app/Http/Controllers');
        $files->ensureDirectoryExists($this->sandbox.'/routes');
        $files->ensureDirectoryExists($this->sandbox.'/resources/views');
        $files->ensureDirectoryExists($this->sandbox.'/database/migrations');
        $files->put($this->sandbox.'/composer.json', json_encode(['autoload' => ['psr-4' => ['App\\' => 'app/']]]));
        $files->put($this->sandbox.'/routes/web.php', "<?php\n\nuse Illuminate\\Support\\Facades\\Route;\n");

        $this->app->setBasePath($this->sandbox);
        $this->app['config']->set('view.paths', [$this->sandbox.'/resources/views']);
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->sandbox);

        parent::tearDown();
    }

    #[Test]
    public function it_scaffolds_views_controllers_and_routes()
    {
        $this->artisan('make:auth', ['--force' => true])->assertSuccessful();

        foreach (['auth/login', 'auth/register', 'auth/verify', 'auth/passwords/confirm', 'auth/passwords/email', 'auth/passwords/reset', 'home', 'layouts/app'] as $view) {
            $this->assertFileExists($this->sandbox."/resources/views/{$view}.blade.php");
        }

        foreach (['Login', 'Register', 'ForgotPassword', 'ResetPassword', 'ConfirmPassword', 'Verification'] as $controller) {
            $this->assertFileExists($this->sandbox."/app/Http/Controllers/Auth/{$controller}Controller.php");
        }

        $home = file_get_contents($this->sandbox.'/app/Http/Controllers/HomeController.php');
        $this->assertStringContainsString('namespace App\Http\Controllers;', $home);

        $routes = file_get_contents($this->sandbox.'/routes/web.php');
        $this->assertSame(1, substr_count($routes, 'GrafiteAuth::routes('));
        $this->assertStringContainsString('\App\Http\Controllers\HomeController::class', $routes);

        $this->assertSame([], glob($this->sandbox.'/database/migrations/*'));
    }

    #[Test]
    public function it_does_not_duplicate_routes_when_run_twice()
    {
        $this->artisan('make:auth', ['--force' => true])->assertSuccessful();
        $this->artisan('make:auth', ['--force' => true])
            ->expectsOutputToContain('already exist')
            ->assertSuccessful();

        $routes = file_get_contents($this->sandbox.'/routes/web.php');
        $this->assertSame(1, substr_count($routes, 'GrafiteAuth::routes('));
    }

    #[Test]
    public function controllers_command_does_not_overwrite_without_force()
    {
        $this->artisan('auth:controllers')->assertSuccessful();

        $login = $this->sandbox.'/app/Http/Controllers/Auth/LoginController.php';
        file_put_contents($login, '<?php // customised');

        $this->artisan('auth:controllers')
            ->expectsOutputToContain('[LoginController.php] controller already exists')
            ->assertSuccessful();
        $this->assertSame('<?php // customised', file_get_contents($login));

        $this->artisan('auth:controllers', ['--force' => true])->assertSuccessful();
        $this->assertStringContainsString('class LoginController', file_get_contents($login));
    }
}
