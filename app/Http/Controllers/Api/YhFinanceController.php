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
                'previousClose' => $data['previousClose'],
                'regularMarketPreviousClose' => $data['regularMarketPreviousClose'],
                'priceChange' => round($priceChange, 2),
                'dayHigh' => $data['dayHigh'],
                'dayLow' => $data['dayLow'],
                'marketCap' => $data['marketCap'],
                'volume' => $data['volume'],
                'open' => $data['open'],
                'ask' => $data['ask'],
                'bid' => $data['bid'],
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
