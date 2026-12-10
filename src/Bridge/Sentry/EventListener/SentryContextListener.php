<?php

declare(strict_types=1);

namespace App\Bridge\Sentry\EventListener;

use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\When;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;

#[When(env: 'prod')]
final readonly class SentryContextListener
{
    public function __construct(
        private Security $security,
    ) {
    }

    #[AsEventListener(event: RequestEvent::class)]
    public function onRequestEvent(): void
    {
        $user = $this->security->getUser();

        // Scope::setUser() merges into the existing user: the previous one must
        // be explicitly removed so it never leaks into the next request when
        // the process is long-running.
        \Sentry\configureScope(static function (\Sentry\State\Scope $scope) use ($user): void {
            $scope->removeUser();

            if (!$user instanceof User) {
                return;
            }

            $scope->setUser([
                'id' => (string) $user->getId(),
                'email' => $user->getEmail(),
            ]);
        });
    }
}
