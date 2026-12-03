<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use App\State\CompanyOwnerProcessor;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity]
#[ApiResource(
    normalizationContext: ['groups' => ['company:read']],
    denormalizationContext: ['groups' => ['company:write']],
    security: "is_granted('ROLE_USER')",
    operations: [
        new GetCollection(),
        new Post(
            processor: CompanyOwnerProcessor::class,
            openapi: new Model\Operation(
                summary: 'Crée une entreprise',
                description: 'L\'entreprise appartient à l\'utilisateur connecté.',
            ),
        ),
        new Get(security: "object.owner == user.getUserIdentifier()"),
        new Patch(security: "object.owner == user.getUserIdentifier()"),
        new Delete(security: "is_granted('ROLE_ADMIN')"),
    ],
)]
#[ApiResource(
    shortName: 'AdminCompany',
    normalizationContext: ['groups' => ['company:read']],
    security: "is_granted('ROLE_ADMIN')",
    operations: [
        new GetCollection(
            uriTemplate: '/admin/companies',
            itemUriTemplate: '/admin/companies/{id}',
        ),
        new Get(uriTemplate: '/admin/companies/{id}'),
    ],
)]
class Company
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    #[Groups(['company:read'])]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['company:read', 'company:write'])]
    public string $name;

    #[ORM\Column(length: 20, unique: true)]
    #[Groups(['company:read', 'company:write'])]
    public string $vatId;

    /** @var Collection<int, PostalAddress> */
    #[ORM\OneToMany(targetEntity: PostalAddress::class, mappedBy: 'company')]
    #[Groups(['company:read'])]
    #[ApiProperty(uriTemplate: '/companies/{companyId}/addresses')]
    public Collection $addresses;

    // L'e-mail du propriétaire
    #[ORM\Column(length: 180, nullable: true)]
    #[Groups(['company:read'])]
    public ?string $owner = null;

    public function __construct()
    {
        $this->addresses = new ArrayCollection();
    }
}
