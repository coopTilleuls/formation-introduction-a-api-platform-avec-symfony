<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ApiResource(types: ['https://schema.org/PostalAddress'])]
class PostalAddress
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[ApiProperty(iris: ['https://schema.org/streetAddress'])]
    public string $streetAddress;

    #[ORM\Column(length: 10)]
    #[ApiProperty(iris: ['https://schema.org/postalCode'])]
    public string $postalCode;

    #[ORM\Column(length: 2)]
    #[ApiProperty(iris: ['https://schema.org/addressCountry'])]
    public string $addressCountry;
}
