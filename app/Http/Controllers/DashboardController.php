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
            'isPositive' => false
        ];

        if(isset($stockValues['AAPL'])) {
            $currentValue = $stockValues['AAPL']['regularMarketPreviousClose'];
            $previousValue = $stockValues['AAPL']['previousClose'];
            
            $percentageChange = 0;
            if ($previousValue > 0) {
                $percentageChange = (($currentValue - $previousValue) / $previousValue) * 100;
            }
            
            $data['regularMarketPreviousClose'] = round($currentValue, 2);
            $data['previousCloseAmount'] = round($currentValue - $previousValue, 2);
            $data['previousClosePercentage'] = round($percentageChange, 2);
            $data['isPositive'] = $percentageChange >= 0;
        }

        return view('dashboard', compact('data'));
    }
}
