<?php

namespace App\Service;

// The email domains that may register. Shared by the registration form and the
// signed registration link, so both steps accept exactly the same addresses.
class AllowedEmailDomains
{
    private const DOMAINS = [
        'edu',
        'us.af.mil',
        'suumail.net',
        'mymacewan.ca'
    ];

    public function allows(string $email): bool
    {
        return preg_match($this->pattern(), $email) === 1;
    }

    // Matches an address at one of the domains or any of their subdomains.
    public function pattern(): string
    {
        $domains = array_map(static fn (string $domain) => preg_quote($domain, '/'), self::DOMAINS);

        return '/@(?:[a-z0-9-]+\.)*(?:' . implode('|', $domains) . ')$/i';
    }

    public function list(): string
    {
        return implode(', ', self::DOMAINS);
    }
}
