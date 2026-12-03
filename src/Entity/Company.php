<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity]
#[ApiResource(
    normalizationContext: ['groups' => ['company:read']],
    denormalizationContext: ['groups' => ['company:write']],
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
    public Collection $addresses;

    public function __construct()
    {
        $this->addresses = new ArrayCollection();
    }
}
