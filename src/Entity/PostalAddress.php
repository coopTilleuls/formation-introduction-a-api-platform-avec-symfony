<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ApiResource(
    types: ['https://schema.org/PostalAddress'],
    normalizationContext: ['groups' => ['address:read']],
    denormalizationContext: ['groups' => ['address:write']],
    operations: [
        new GetCollection(),
        new GetCollection(
            uriTemplate: '/postal_addresses/latest',
            paginationItemsPerPage: 5,
        ),
        new Post(),
        new Get(),
        new Patch(),
    ],
)]
class PostalAddress
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    #[Groups(['address:read'])]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[ApiProperty(iris: ['https://schema.org/streetAddress'])]
    #[Groups(['address:read', 'address:write', 'company:read'])]
    #[Assert\NotBlank]
    public string $streetAddress;

    #[ORM\Column(length: 10)]
    #[ApiProperty(iris: ['https://schema.org/postalCode'])]
    #[Groups(['address:read', 'address:write'])]
    #[Assert\NotBlank]
    public string $postalCode;

    #[ORM\Column(length: 2)]
    #[ApiProperty(iris: ['https://schema.org/addressCountry'])]
    #[Groups(['address:read', 'address:write'])]
    #[Assert\Country]
    public string $addressCountry;

    #[ORM\ManyToOne(inversedBy: 'addresses')]
    #[Groups(['address:read', 'address:write'])]
    public ?Company $company = null;
}
