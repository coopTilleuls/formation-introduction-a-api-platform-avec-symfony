<?php

namespace App\Tests\Api;

use ApiPlatform\Test\ApiTestCase;
use App\Factory\CompanyFactory;
use App\Factory\ContactFactory;
use PHPUnit\Framework\Attributes\Test;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class ContactsTest extends ApiTestCase
{
    use AuthenticatedClientTrait, ResetDatabase, Factories;

    #[Test]
    public function listOnlyMyContacts(): void
    {
        ContactFactory::createMany(2, ['company' => CompanyFactory::new(['owner' => 'user@example.com'])]);
        ContactFactory::createMany(3, ['company' => CompanyFactory::new(['owner' => 'admin@example.com'])]);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('GET', '/contacts');

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains(['totalItems' => 2]);
    }

    #[Test]
    public function anotherUserCannotReadMyContact(): void
    {
        $contact = ContactFactory::createOne(['company' => CompanyFactory::new(['owner' => 'admin@example.com'])]);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('GET', '/contacts/'.$contact->id);

        $this->assertResponseStatusCodeSame(403);
    }

    #[Test]
    public function filterByCompany(): void
    {
        $mine = CompanyFactory::createOne(['owner' => 'user@example.com']);
        ContactFactory::createMany(2, ['company' => $mine]);
        ContactFactory::createOne(['company' => CompanyFactory::new(['owner' => 'user@example.com'])]);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('GET', '/contacts', ['query' => ['company' => '/companies/'.$mine->id]]);

        $this->assertJsonContains(['totalItems' => 2]);
    }

    #[Test]
    public function invalidEmailIsRejected(): void
    {
        $company = CompanyFactory::createOne(['owner' => 'user@example.com']);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('POST', '/contacts', ['json' => [
            'name' => 'Jeanne Martin',
            'email' => 'pas-un-email',
            'company' => '/companies/'.$company->id,
        ]]);

        $this->assertResponseStatusCodeSame(422);
    }

    #[Test]
    public function noDelete(): void
    {
        $contact = ContactFactory::createOne(['company' => CompanyFactory::new(['owner' => 'user@example.com'])]);
        $client = $this->createAuthenticatedClient('user@example.com');

        $client->request('DELETE', '/contacts/'.$contact->id);

        $this->assertResponseStatusCodeSame(405);
    }
}
