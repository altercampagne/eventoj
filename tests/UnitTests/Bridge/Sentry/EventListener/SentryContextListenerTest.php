<?php

declare(strict_types=1);

namespace App\Tests\UnitTests\Bridge\Sentry\EventListener;

use App\Bridge\Sentry\EventListener\SentryContextListener;
use App\Entity\User;
use PHPUnit\Framework\TestCase;
use Sentry\ClientBuilder;
use Sentry\SentrySdk;
use Sentry\State\Hub;
use Sentry\State\Scope;
use Symfony\Bundle\SecurityBundle\Security;

final class SentryContextListenerTest extends TestCase
{
    protected function setUp(): void
    {
        SentrySdk::setCurrentHub(new Hub(ClientBuilder::create([])->getClient()));
    }

    protected function tearDown(): void
    {
        SentrySdk::setCurrentHub(new Hub());
    }

    public function testConnectedUserIsSetOnTheScope(): void
    {
        $user = $this->createUser('jane@example.com');

        $this->createListener($user)->onRequestEvent();

        $scopeUser = $this->getScopeUser();
        self::assertNotNull($scopeUser);
        self::assertSame((string) $user->getId(), $scopeUser->getId());
        self::assertSame('jane@example.com', $scopeUser->getEmail());
    }

    public function testUserDoesNotLeakIntoTheNextAnonymousRequest(): void
    {
        $this->createListener($this->createUser('jane@example.com'))->onRequestEvent();
        $this->createListener(null)->onRequestEvent();

        self::assertNull($this->getScopeUser());
    }

    public function testUserIsReplacedByTheNextConnectedUser(): void
    {
        $this->createListener($this->createUser('jane@example.com'))->onRequestEvent();
        $other = $this->createUser('john@example.com');
        $this->createListener($other)->onRequestEvent();

        $scopeUser = $this->getScopeUser();
        self::assertNotNull($scopeUser);
        self::assertSame((string) $other->getId(), $scopeUser->getId());
        self::assertSame('john@example.com', $scopeUser->getEmail());
    }

    private function createUser(string $email): User
    {
        $user = new User();
        $user->setEmail($email);

        return $user;
    }

    private function createListener(?User $user): SentryContextListener
    {
        $security = $this->createStub(Security::class);
        $security->method('getUser')->willReturn($user);

        return new SentryContextListener($security);
    }

    private function getScopeUser(): ?\Sentry\UserDataBag
    {
        $scopeUser = null;
        \Sentry\configureScope(static function (Scope $scope) use (&$scopeUser): void {
            $scopeUser = $scope->getUser();
        });

        return $scopeUser;
    }
}
