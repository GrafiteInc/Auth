<?php

namespace Grafite\Auth\Tests\Foundations;

use Grafite\Auth\Foundation\SendsPasswordResetEmails;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Auth\User;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\Factories\UserFactory;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

class SendsPasswordResetEmailsTest extends TestCase
{
    protected function defineEnvironment($app)
    {
        $app['config']->set('auth.providers.users.model', NotifiableUser::class);
    }

    protected function defineDatabaseMigrations()
    {
        $this->loadLaravelMigrations();
    }

    protected function defineRoutes($router)
    {
        $router->post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
            ->middleware('web')
            ->name('password.email');
    }

    #[Test]
    public function it_sends_a_reset_link_to_a_known_user()
    {
        Notification::fake();

        $user = UserFactory::new()->create();

        $this->postJson('password/email', ['email' => $user->email])
            ->assertOk()
            ->assertExactJson(['message' => trans('passwords.sent')]);

        Notification::assertSentTimes(ResetPassword::class, 1);
    }

    #[Test]
    public function it_does_not_reveal_unknown_emails()
    {
        Notification::fake();

        $this->postJson('password/email', ['email' => 'nobody@example.com'])
            ->assertOk()
            ->assertExactJson(['message' => trans('passwords.sent')]);

        Notification::assertNothingSent();
    }

    #[Test]
    public function it_does_not_reveal_broker_throttling_for_known_users()
    {
        Notification::fake();

        $user = UserFactory::new()->create();

        $this->postJson('password/email', ['email' => $user->email])->assertOk();

        $this->postJson('password/email', ['email' => $user->email])
            ->assertOk()
            ->assertExactJson(['message' => trans('passwords.sent')]);

        Notification::assertSentTimes(ResetPassword::class, 1);
    }

    #[Test]
    public function it_still_validates_the_email()
    {
        $this->postJson('password/email', ['email' => 'not-an-email'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }
}

class ForgotPasswordController
{
    use SendsPasswordResetEmails;
}

class NotifiableUser extends User
{
    use Notifiable;

    protected $table = 'users';
}
