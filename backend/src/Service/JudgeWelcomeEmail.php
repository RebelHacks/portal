<?php

namespace App\Service;

use App\Entity\Hackathon;
use App\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

// Sent by app:send-email-acceptance --judge, to an account app:add-judge made.
class JudgeWelcomeEmail
{
    public function __construct(private MailerInterface $mailer)
    {
    }

    public function send(User $judge, Hackathon $hackathon): void
    {
        $this->mailer->send((new TemplatedEmail())
            ->to($judge->getEmail())
            ->subject(sprintf('Judging at %s', $hackathon->getName()))
            ->htmlTemplate('emails/judge_welcome.html.twig')
            ->textTemplate('emails/judge_welcome.txt.twig')
            ->context([
                'judge' => $judge,
                'hackathon' => $hackathon,
            ]));
    }
}
