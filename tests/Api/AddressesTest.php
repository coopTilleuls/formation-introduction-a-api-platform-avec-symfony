<?php

namespace App\Tests\Api;

use ApiPlatform\Test\ApiTestCase;
use PHPUnit\Framework\Attributes\Test;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class AddressesTest extends ApiTestCase
{
    use AuthenticatedClientTrait, ResetDatabase, Factories;

    #[Test]
    public function invalidAddressIsRejected(): void
    {
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('POST', '/postal_addresses', ['json' => [
            'streetAddress' => '46 rue de Strasbourg',
            'postalCode' => '44000',
            'addressCountry' => 'France',
        ]]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertJsonContains(['violations' => [['propertyPath' => 'addressCountry']]]);
    }
}
