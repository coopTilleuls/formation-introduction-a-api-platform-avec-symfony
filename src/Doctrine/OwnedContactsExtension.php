<?php

namespace App\Doctrine;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Entity\Contact;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

final class OwnedContactsExtension implements QueryCollectionExtensionInterface
{
    public function __construct(private Security $security) {}

    public function applyToCollection(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator,
        string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        if (Contact::class !== $operation?->getClass() || $this->security->isGranted('ROLE_ADMIN')) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $company = $queryNameGenerator->generateJoinAlias('company');
        $queryBuilder
            ->join("$alias.company", $company)
            ->andWhere("$company.owner = :owner")
            ->setParameter('owner', $this->security->getUser()?->getUserIdentifier());
    }
}
