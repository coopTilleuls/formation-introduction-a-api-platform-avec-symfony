<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Operation;

#[ApiResource(
    types: ['https://schema.org/PostalAddress'],
    operations: [
        new GetCollection(provider: [self::class, 'provideCollection']),
        new Get(provider: [self::class, 'provideItem']),
    ],
)]
final class PostalAddress
{
    public function __construct(
        #[ApiProperty(identifier: true)]
        public readonly int $id,
        #[ApiProperty(iris: ['https://schema.org/streetAddress'])]
        public readonly string $streetAddress,
        #[ApiProperty(iris: ['https://schema.org/postalCode'])]
        public readonly string $postalCode,
        #[ApiProperty(iris: ['https://schema.org/addressCountry'])]
        public readonly string $addressCountry,
    ) {}

    public static function provideCollection(): array
    {
        return [
            new self(1, '46 rue de Strasbourg', '44000', 'FR'),
            new self(2, '82 rue Winston Churchill', '59160', 'FR'),
        ];
    }

    public static function provideItem(Operation $operation, array $uriVariables = []): ?self
    {
        foreach (self::provideCollection() as $address) {
            if ($address->id === (int) $uriVariables['id']) {
                return $address;
            }
        }

        return null;
    }
}
