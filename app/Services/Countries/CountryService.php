<?php

namespace App\Services\Countries;

use Illuminate\Support\Facades\Cache;

class CountryService
{
    public function __construct(
        private readonly CountryProvider $provider,
    ) {
    }

    /**
     * @return array<int, array{name:string,flag:string}>
     */
    public function getCountries(): array
    {
        /** @var array<int, array{name:string,flag:string}> $countries */
        $countries = Cache::remember(
            'countries.flags.all',
            now()->addHours(12),
            fn (): array => $this->provider->all(),
        );

        return $countries;
    }
}
