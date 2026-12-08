<?php

namespace Grafite\Auth\Tests\Foundations;

use Grafite\Auth\Foundation\ConfirmsPasswords;
use Orchestra\Testbench\Factories\UserFactory;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ConfirmsPasswordsTest extends TestCase
{
    protected function defineDatabaseMigrations()
    {
        $this->loadLaravelMigrations();
    }

    protected function defineRoutes($router)
    {
        $router->post('password/confirm', [ConfirmPasswordController::class, 'confirm'])
            ->middleware(['web', 'auth']);
    }

    #[Test]
    public function it_confirms_the_current_password()
    {
        $user = UserFactory::new()->create();

        $this->actingAs($user)
            ->postJson('password/confirm', ['password' => 'password'])
            ->assertNoContent();

        $this->assertNotNull(session('auth.password_confirmed_at'));
    }

    #[Test]
    public function it_rejects_an_incorrect_password()
    {
        $user = UserFactory::new()->create();

        $this->actingAs($user)
            ->postJson('password/confirm', ['password' => 'wrong-password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $this->assertNull(session('auth.password_confirmed_at'));
    }
}

class ConfirmPasswordController
{
    use ConfirmsPasswords;
}
