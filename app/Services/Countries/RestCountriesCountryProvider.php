<?php

namespace App\Services\Countries;

use Illuminate\Support\Facades\Http;

class RestCountriesCountryProvider implements CountryProvider
{
    /**
     * @return array<int, array{name:string,flag:string}>
     */
    public function all(): array
    {
        $response = Http::baseUrl('https://restcountries.com')
            ->acceptJson()
            ->timeout(15)
            ->get('/v3.1/all', [
                'fields' => 'name,flags',
            ])
            ->throw();

        /** @var array<int, array{name?: array{common?: string}, flags?: array{svg?: string,png?: string}} > $payload */
        $payload = $response->json();

        return collect($payload)
            ->map(static function (array $country): ?array {
                $name = $country['name']['common'] ?? null;
                $flag = $country['flags']['svg'] ?? $country['flags']['png'] ?? null;

                if (! is_string($name) || ! is_string($flag)) {
                    return null;
                }

                return [
                    'name' => $name,
                    'flag' => $flag,
                ];
            })
            ->filter()
            ->sortBy('name')
            ->values()
            ->all();
    }
}
