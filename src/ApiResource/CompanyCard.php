<?php

namespace App\ApiResource;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Company as CompanyEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[ApiResource(
    shortName: 'Directory',
    stateOptions: new Options(entityClass: CompanyEntity::class),
    operations: [new GetCollection(), new Get()],
)]
#[Map(source: CompanyEntity::class)]
final class CompanyCard
{
    public int $id;

    #[Map(source: 'name')]
    public string $displayName;

    #[Map(source: 'addresses', transform: [self::class, 'count'])]
    public int $addressCount;

    public static function count(mixed $value, object $source): int
    {
        return \count($value);
    }
}
