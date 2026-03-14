<?php

namespace App\Services\Countries;

interface CountryProvider
{
    /**
     * @return array<int, array{name:string,flag:string}>
     */
    public function all(): array;
}
