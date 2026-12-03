<?php

namespace App\Tests\Api;

use ApiPlatform\Test\Client;

trait AuthenticatedClientTrait
{
    private function createAuthenticatedClient(string $email): Client
    {
        $token = static::createClient()->request('POST', '/auth', [
            'json' => ['email' => $email, 'password' => 'password'],
        ])->toArray()['token'];

        return static::createClient([], ['auth_bearer' => $token]);
    }
}
