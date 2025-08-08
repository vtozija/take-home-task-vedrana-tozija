<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\YhFinanceService;
use Illuminate\Support\Facades\Log;

class YhFinanceController extends Controller
{
    public function getCurrentStockValues()
    {
        try {
            $service = app(YhFinanceService::class);
            $stockValues = $service->getCurrentStockValues();
            
            if (!isset($stockValues['AAPL'])) {
                return response()->json([]);
            }
            
            $data = $stockValues['AAPL'];
            
            $midpoint = ($data['ask'] + $data['bid']) / 2;
            $priceChange = $midpoint - $data['previousClose'];
            
            $response = [
                'previousClose' => $data['previousClose'] ?? null,
                'regularMarketPreviousClose' => $data['regularMarketPreviousClose'] ?? null,
                'priceChange' => isset($priceChange) ? round($priceChange, 2) : null,
                'dayHigh' => $data['dayHigh'] ?? null,
                'dayLow' => $data['dayLow'] ?? null,
                'marketCap' => $data['marketCap'] ?? null,
                'volume' => $data['volume'] ?? null,
                'open' => $data['open'] ?? null,
                'ask' => $data['ask'] ?? null,
                'bid' => $data['bid'] ?? null,
            ];            
            
            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Error fetching current stock values: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Failed to fetch stock values',
                'message' => 'An error occurred while retrieving stock data'
            ], 500);
        }
    }
}
