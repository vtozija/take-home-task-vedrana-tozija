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
            
            return response()->json($stockValues);
        } catch (\Exception $e) {
            Log::error('Error fetching current stock values: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Failed to fetch stock values',
                'message' => 'An error occurred while retrieving stock data'
            ], 500);
        }
    }
}
