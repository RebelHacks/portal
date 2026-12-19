<?php

namespace App\Service;

use App\Entity\Application;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;

class AcceptanceEmailService
{
    public function __construct(
        private MailerInterface $mailer,
        private DiscordJoinLinkService $discordJoinLink,
        #[Autowire('%env(MAILER_FROM)%')]
        private string $organizerEmail,
    ) {
    }

    public function send(Application $application): void
    {
        $hacker = $application->getUser();
        $hackathon = $application->getHackathon();

        $this->mailer->send((new TemplatedEmail())
            ->to($hacker->getEmail())
            ->subject(sprintf('You have been accepted into %s!', $hackathon->getName()))
            ->htmlTemplate('emails/application_accepted.html.twig')
            ->bcc($this->organizerEmail)
            ->context([
                'hacker' => $hacker,
                'hackathon' => $hackathon,
                'discordLink' => $this->discordJoinLink->getJoinUrl($application),
            ]));
    }
}
