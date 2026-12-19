<?php

namespace App\Service;

class UrlService
{
    private const DISCORD = 'https://discord.com';
    private const DISCORD_API = self::DISCORD . '/api/v10';

    public function getDiscordAuthorizeUrl(array $query): string
    {
        return sprintf('%s/oauth2/authorize?%s', self::DISCORD, http_build_query($query, encoding_type: PHP_QUERY_RFC3986));
    }

    public function getDiscordTokenUrl(): string
    {
        return self::DISCORD_API . '/oauth2/token';
    }

    public function getDiscordCurrentUserUrl(): string
    {
        return self::DISCORD_API . '/users/@me';
    }

    public function getDiscordGuildMemberUrl(string $guildId, string $userId): string
    {
        return sprintf('%s/guilds/%s/members/%s', self::DISCORD_API, $guildId, $userId);
    }

    public function getDiscordGuildMemberRoleUrl(string $guildId, string $userId, string $roleId): string
    {
        return sprintf('%s/roles/%s', $this->getDiscordGuildMemberUrl($guildId, $userId), $roleId);
    }

    public function getDiscordServerUrl(string $guildId): string
    {
        return sprintf('%s/channels/%s', self::DISCORD, $guildId);
    }
}
