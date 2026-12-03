<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\State\AddressSuggestionProvider;

#[ApiResource(operations: [
    new GetCollection(
        uriTemplate: '/address_suggestions',
        provider: AddressSuggestionProvider::class,
        parameters: [
            'q' => new QueryParameter(
                required: true,
                schema: ['type' => 'string', 'minLength' => 3],
            ),
        ],
    ),
])]
final class AddressSuggestion
{
    public function __construct(
        public readonly string $label,
        public readonly string $postalCode,
        public readonly string $city,
    ) {}
}
