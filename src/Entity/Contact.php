<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\IriFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ApiResource(
    types: ['https://schema.org/Person'],
    normalizationContext: ['groups' => ['contact:read']],
    denormalizationContext: ['groups' => ['contact:write']],
    security: "is_granted('ROLE_USER')",
    operations: [
        new GetCollection(parameters: [
            'company' => new QueryParameter(filter: new IriFilter()),
        ]),
        new Post(securityPostDenormalize: "object.company.owner == user.getUserIdentifier()"),
        new Get(security: "object.company.owner == user.getUserIdentifier()"),
        new Patch(
            security: "object.company.owner == user.getUserIdentifier()",
            securityPostDenormalize: "object.company.owner == user.getUserIdentifier()",
        ),
    ],
)]
class Contact
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    #[Groups(['contact:read'])]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['contact:read', 'contact:write'])]
    #[Assert\NotBlank]
    public string $name;

    #[ORM\Column(length: 180)]
    #[Groups(['contact:read', 'contact:write'])]
    #[Assert\NotBlank, Assert\Email]
    public string $email;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['contact:read', 'contact:write'])]
    public Company $company;
}
