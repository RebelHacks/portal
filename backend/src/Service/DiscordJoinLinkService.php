<?php

namespace App\Service;

use App\Entity\Application;
use Symfony\Component\HttpFoundation\Exception\SignedUriException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class DiscordJoinLinkService
{
    public function __construct(
        private UriSigner $signer,
        private UrlGeneratorInterface $urls,
    ) {
    }

    public function getJoinUrl(Application $application): string
    {
        return $this->signer->sign($this->urls->generate('app_discord_join', [
            'application' => $application->getId(),
        ], UrlGeneratorInterface::ABSOLUTE_URL));
    }

    public function getApplicationIdFromRequest(Request $request): ?int
    {
        try {
            $this->signer->verify($request);
        } catch (SignedUriException) {
            return null;
        }

        return $request->query->getInt('application');
    }
}
