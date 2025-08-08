<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class YhFinanceService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.yh-finance.api_key');
        $this->baseUrl = config('services.yh-finance.base_url');
    }

    public function getCurrentStockValues(): array
    {
        $response = Http::withHeaders([
            'x-rapidapi-ua' => 'RapidAPI-Playground',
            'x-rapidapi-host' => $this->baseUrl,
            'x-rapidapi-key' => $this->apiKey,
            'Content-Type' => 'application/json'
        ])->get('https://' . $this->baseUrl . '/stock/get_summary', [
            'symbol' => 'AAPL'
        ]);

        return $response->json();
    }
}