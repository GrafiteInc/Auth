<?php

namespace Grafite\Auth\Tests\Foundations;

use Grafite\Auth\Foundation\VerifiesEmails;
use Orchestra\Testbench\Factories\UserFactory;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

class VerifiesEmailsTest extends TestCase
{
    protected function defineDatabaseMigrations()
    {
        $this->loadLaravelMigrations();
    }

    protected function defineRoutes($router)
    {
        $router->get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
            ->middleware(['web', 'auth']);
    }

    #[Test]
    public function it_verifies_the_users_email()
    {
        $user = UserFactory::new()->unverified()->create();

        $this->actingAs($user)
            ->getJson('email/verify/'.$user->getKey().'/'.sha1($user->email))
            ->assertNoContent();

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    #[Test]
    public function it_rejects_another_users_id()
    {
        $user = UserFactory::new()->unverified()->create();
        $other = UserFactory::new()->unverified()->create();

        $this->actingAs($user)
            ->getJson('email/verify/'.$other->getKey().'/'.sha1($user->email))
            ->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    #[Test]
    public function it_rejects_an_invalid_hash()
    {
        $user = UserFactory::new()->unverified()->create();

        $this->actingAs($user)
            ->getJson('email/verify/'.$user->getKey().'/'.sha1('someone@else.com'))
            ->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}

class VerificationController
{
    use VerifiesEmails;
}
