<?php

namespace App\Http\Controllers;

use App\Services\YhFinanceService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $service = app(YhFinanceService::class);
        $stockValues = $service->getCurrentStockValues();
        
        $data = [
            'regularMarketPreviousClose' => 0,
            'previousCloseAmount' => 0,
            'previousClosePercentage' => 0,
            'isPositive' => false,
        ];

        if (!empty($stockValues['AAPL'])) {
            $currentValue = $stockValues['AAPL']['regularMarketPreviousClose'] ?? 0;
            $previousValue = $stockValues['AAPL']['previousClose'] ?? 0;

            $previousCloseAmount = $currentValue - $previousValue;
            $previousClosePercentage = 0;

            if ($previousValue > 0) {
                $previousClosePercentage = ($previousCloseAmount / $previousValue) * 100;
            }

            $data = [
                'regularMarketPreviousClose' => round($currentValue, 2),
                'previousCloseAmount' => round($previousCloseAmount, 2),
                'previousClosePercentage' => round($previousClosePercentage, 2),
                'isPositive' => $previousClosePercentage >= 0,
            ];
        }

        return view('dashboard', compact('data'));
    }
}
