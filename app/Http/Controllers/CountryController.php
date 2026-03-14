<?php

namespace App\Http\Controllers;

use App\Services\Countries\CountryService;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class CountryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('CountriesFlags');
    }

    public function data(CountryService $countryService): JsonResponse
    {
        return response()->json([
            'data' => $countryService->getCountries(),
        ]);
    }
}
