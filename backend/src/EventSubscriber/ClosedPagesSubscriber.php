<?php

namespace App\EventSubscriber;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

// Until HACKER_PAGES_OPEN is on, a hacker's portal is the lobby and nothing else.
// Every other page sends them back to it. Judges get the same with JUDGE_PAGES_OPEN and their home page.
// Organizers are not affected.
class ClosedPagesSubscriber implements EventSubscriberInterface
{
    // A new page is shut to hackers and judges unless it's added here.
    private const OPEN_ROUTES = [
        'app_discord_join',
        'app_discord_callback',
        'app_home',
        'app_lobby',
        'app_login',
        'app_login_link',
        'app_login_link_check',
        'app_logout',
        'app_password_new',
        'app_register',
        'app_register_sent',
        'app_register_verify',
        'app_register_finish',
        'app_terms',
    ];

    public function __construct(
        private Security $security,
        private UrlGeneratorInterface $urls,
        #[Autowire('%app.hacker_pages_open%')]
        private bool $open,
        #[Autowire('%app.judge_pages_open%')]
        private bool $judgesOpen,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        // The default priority runs after the firewall, so the logged-in user is known.
        return [KernelEvents::REQUEST => 'onRequest'];
    }

    public function onRequest(RequestEvent $event): void
    {
        $route = $event->getRequest()->attributes->get('_route');

        if (!$event->isMainRequest() || \in_array($route, self::OPEN_ROUTES, true)) {
            return;
        }
        if ($this->security->getUser() === null || $this->security->isGranted('ROLE_ADMIN')) {
            return;
        }

        if ($this->security->isGranted('ROLE_JUDGE')) {
            if (!$this->judgesOpen && $route !== 'app_judge') {
                $event->setResponse(new RedirectResponse($this->urls->generate('app_judge')));
            }

            return;
        }

        if (!$this->open) {
            $event->setResponse(new RedirectResponse($this->urls->generate('app_lobby')));
        }
    }
}
