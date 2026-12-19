<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class DiscordService
{
    public function __construct(
        private HttpClientInterface $http,
        private UrlService $urls,
        private UrlGeneratorInterface $routes,
        #[Autowire('%env(DISCORD_CLIENT_ID)%')]
        private string $clientId,
        #[Autowire('%env(DISCORD_CLIENT_SECRET)%')]
        private string $clientSecret,
        #[Autowire('%env(DISCORD_BOT_TOKEN)%')]
        private string $botToken,
        #[Autowire('%env(DISCORD_GUILD_ID)%')]
        private string $guildId,
        #[Autowire('%env(DISCORD_HACKER_ROLE_ID)%')]
        private string $hackerRoleId,
    ) {
    }

    public function getLoginUrl(string $state): string
    {
        return $this->urls->getDiscordAuthorizeUrl([
            'client_id' => $this->clientId,
            'response_type' => 'code',
            'redirect_uri' => $this->getRedirectUrl(),
            'scope' => 'identify guilds.join',
            'state' => $state,
        ]);
    }

    public function getUserFromLoginCode(string $code): array
    {
        $accessToken = $this->http->request('POST', $this->urls->getDiscordTokenUrl(), [
            'auth_basic' => [$this->clientId, $this->clientSecret],
            'body' => [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => $this->getRedirectUrl(),
            ],
        ])->toArray()['access_token'];

        $id = $this->http->request('GET', $this->urls->getDiscordCurrentUserUrl(), ['auth_bearer' => $accessToken])->toArray()['id'];

        return ['id' => $id, 'accessToken' => $accessToken];
    }

    public function addHackerToServer(string $userId, string $accessToken): void
    {
        $this->sendAsBot('PUT', $this->urls->getDiscordGuildMemberUrl($this->guildId, $userId), ['json' => ['access_token' => $accessToken]]);
        $this->sendAsBot('PUT', $this->urls->getDiscordGuildMemberRoleUrl($this->guildId, $userId, $this->hackerRoleId));
    }

    public function getServerUrl(): string
    {
        return $this->urls->getDiscordServerUrl($this->guildId);
    }

    private function getRedirectUrl(): string
    {
        return $this->routes->generate('app_discord_callback', [], UrlGeneratorInterface::ABSOLUTE_URL);
    }

    private function sendAsBot(string $method, string $url, array $options = []): void
    {
        $this->http->request($method, $url, ['headers' => ['Authorization' => 'Bot ' . $this->botToken]] + $options)->getHeaders();
    }
}
