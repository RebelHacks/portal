<?php

namespace App\Controller;

use App\Entity\Application;
use App\Enum\ApplicationStatus;
use App\Service\DiscordJoinLinkService;
use App\Service\DiscordService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface as HttpClientException;

class DiscordController extends AbstractController
{
    private const LOGIN = 'discord_login';

    public function __construct(
        private DiscordService $discord,
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/discord/join', name: 'app_discord_join', methods: ['GET'])]
    public function join(Request $request, DiscordJoinLinkService $link): Response
    {
        $application = $this->getAcceptedApplication($link->getApplicationIdFromRequest($request));
        if (!$application)
            return $this->renderResult('That link isn\'t valid. Please use the one in your acceptance email.');

        $state = bin2hex(random_bytes(16));
        $request->getSession()->set(self::LOGIN, ['state' => $state, 'applicationId' => $application->getId()]);

        return $this->redirect($this->discord->getLoginUrl($state));
    }

    #[Route('/discord/callback', name: 'app_discord_callback', methods: ['GET'])]
    public function callback(Request $request): Response
    {
        $login = $request->getSession()->remove(self::LOGIN);
        $application = $this->getAcceptedApplication($login['applicationId'] ?? null);

        if (
            !$application
            || !hash_equals($login['state'], $request->query->getString('state'))
            || !$request->query->has('code')
        )
            return $this->renderResult('The Discord login didn\'t finish. Please open the link in your acceptance email again.');

        try {
            $user = $this->discord->getUserFromLoginCode($request->query->getString('code'));
            $claimedBy = $application->getDiscordUserId();
            if ($claimedBy && $claimedBy !== $user['id'])
                return $this->renderResult('Another Discord account already used this link. If that wasn\'t you, email info@rebelhacks.com.');

            $this->discord->addHackerToServer($user['id'], $user['accessToken']);
        } catch (HttpClientException $exception) {
            $this->logger->error('Discord join failed: {class}: {reason}', [
                'exception' => $exception,
                'class' => $exception::class,
                'reason' => mb_substr($exception->getMessage(), 0, 1000),
            ]);

            return $this->renderResult('Something went wrong adding you to our Discord. Please email info@rebelhacks.com.');
        }

        $application->setDiscordUserId($user['id']);
        $this->em->flush();

        return $this->renderResult(
            sprintf('You\'re in our Discord with the %s role.', $application->getHackathon()->getName()),
            $this->discord->getServerUrl(),
        );
    }

    private function getAcceptedApplication(?int $id): ?Application
    {
        $application = $id ? $this->em->find(Application::class, $id) : null;

        return $application?->getStatus() === ApplicationStatus::Accepted ? $application : null;
    }

    private function renderResult(string $message, ?string $server = null): Response
    {
        return $this->render('discord/result.html.twig', ['message' => $message, 'server' => $server]);
    }
}
