<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\IriFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\SortFilter;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Filter\AddressSearchFilter;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ApiResource(
    types: ['https://schema.org/PostalAddress'],
    normalizationContext: ['groups' => ['address:read']],
    denormalizationContext: ['groups' => ['address:write']],
    order: ['postalCode' => 'ASC'],
    paginationClientItemsPerPage: true,
    paginationMaximumItemsPerPage: 50,
    operations: [
        new GetCollection(parameters: [
            'addressCountry' => new QueryParameter(filter: new ExactFilter()),
            'streetAddress' => new QueryParameter(filter: new PartialSearchFilter()),
            'company' => new QueryParameter(filter: new IriFilter()),
            'order[:property]' => new QueryParameter(
                filter: new SortFilter(),
                properties: ['postalCode', 'streetAddress'],
            ),
            'q' => new QueryParameter(filter: new AddressSearchFilter()),
        ]),
        new GetCollection(
            uriTemplate: '/postal_addresses/latest',
            paginationItemsPerPage: 5,
        ),
        new Post(),
        new Get(),
        new Patch(),
    ],
)]
#[ApiResource(
    uriTemplate: '/companies/{companyId}/addresses',
    uriVariables: [
        'companyId' => new Link(fromClass: Company::class, toProperty: 'company'),
    ],
    normalizationContext: ['groups' => ['address:read']],
    operations: [new GetCollection()],
)]
class PostalAddress
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    #[Groups(['address:read'])]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[ApiProperty(iris: ['https://schema.org/streetAddress'])]
    #[Groups(['address:read', 'address:write'])]
    #[Assert\NotBlank]
    public string $streetAddress;

    /** Code postal, sans espace. */
    #[ORM\Column(length: 10)]
    #[ApiProperty(iris: ['https://schema.org/postalCode'], example: '44000')]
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
