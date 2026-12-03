<?php

namespace App\Tests\Api;

use ApiPlatform\Test\ApiTestCase;
use App\Entity\Company;
use App\Factory\CompanyFactory;
use PHPUnit\Framework\Attributes\Test;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class CompaniesTest extends ApiTestCase
{
    use AuthenticatedClientTrait, ResetDatabase, Factories;

    #[Test]
    public function anonymousIsRejected(): void
    {
        static::createClient()->request('GET', '/companies');

        $this->assertResponseStatusCodeSame(401);
    }

    #[Test]
    public function listOnlyMyCompanies(): void
    {
        CompanyFactory::createMany(3, ['owner' => 'user@example.com']);
        CompanyFactory::createMany(2, ['owner' => 'admin@example.com']);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('GET', '/companies');

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains(['totalItems' => 3]);
        $this->assertMatchesResourceCollectionJsonSchema(Company::class);
    }

    #[Test]
    public function anotherUserCannotUpdateMyCompany(): void
    {
        $company = CompanyFactory::createOne(['owner' => 'admin@example.com']);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('PATCH', '/companies/'.$company->id, [
            'headers' => ['Content-Type' => 'application/merge-patch+json'],
            'json' => ['name' => 'Piratée'],
        ]);

        $this->assertResponseStatusCodeSame(403);
    }
}
