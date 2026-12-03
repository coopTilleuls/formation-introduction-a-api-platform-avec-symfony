<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\ApiResource\AddressSuggestion;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * @implements ProviderInterface<AddressSuggestion>
 */
final class AddressSuggestionProvider implements ProviderInterface
{
    public function __construct(private HttpClientInterface $client) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $q = $operation->getParameters()->get('q')->getValue();

        $features = $this->client->request('GET', 'https://data.geopf.fr/geocodage/search', [
            'query' => ['q' => $q, 'limit' => 10],
        ])->toArray()['features'];

        return array_map(static fn (array $f) => new AddressSuggestion(
            $f['properties']['label'],
            $f['properties']['postcode'],
            $f['properties']['city'],
        ), $features);
    }
}
