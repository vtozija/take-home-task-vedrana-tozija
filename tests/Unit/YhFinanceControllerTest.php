<?php

namespace Tests\Unit;

use App\Http\Controllers\Api\YhFinanceController;
use App\Services\YhFinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;

class YhFinanceControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_current_stock_values_returns_filtered_response()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $mockData = [
            'AAPL' => [
                'previousClose' => 213.275,
                'regularMarketPreviousClose' => 213.275,
                'dayHigh' => 220.85,
                'dayLow' => 216.58,
                'marketCap' => 3265333035008,
                'volume' => 88216381,
                'open' => 218.875,
                'ask' => 220.19,
                'bid' => 220.06,
                'algorithm' => null,
                'askSize' => 200,
                'averageDailyVolume10Day' => 63196890,
                'averageVolume' => 54179387,
                'averageVolume10days' => 63196890,
                'beta' => 1.165,
                'bidSize' => 400,
                'coinMarketCapLink' => null,
                'currency' => 'USD',
                'dividendRate' => 1.04,
                'dividendYield' => 0.0049,
                'exDividendDate' => '-',
                'fiftyDayAverage' => 205.693,
                'fiftyTwoWeekHigh' => 260.1,
                'fiftyTwoWeekLow' => 169.21,
                'fiveYearAvgDividendYield' => 0.55,
                'forwardPE' => 26.477736,
                'fromCurrency' => null,
                'lastMarket' => null,
                'maxAge' => 1,
                'payoutRatio' => 0.1533,
                'priceHint' => 2,
                'priceToSalesTrailing12Months' => 7.9910264,
                'regularMarketDayHigh' => 220.85,
                'regularMarketDayLow' => 216.58,
                'regularMarketOpen' => 218.875,
                'regularMarketVolume' => 88216381,
                'toCurrency' => null,
                'tradeable' => false,
                'trailingAnnualDividendRate' => 1.01,
                'trailingAnnualDividendYield' => 0.00473567,
                'trailingPE' => 33.388466,
                'twoHundredDayAverage' => 221.19266
            ]
        ];
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andReturn($mockData);

        $this->app->instance(YhFinanceService::class, $mockService);

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        
        $responseData = $response->getData(true);
        
        $expectedFields = [
            'previousClose', 'regularMarketPreviousClose', 'priceChange', 
            'dayHigh', 'dayLow', 'marketCap', 'volume', 'open', 'ask', 'bid'
        ];
        
        foreach ($expectedFields as $field) {
            $this->assertArrayHasKey($field, $responseData);
        }
        
        $this->assertArrayNotHasKey('algorithm', $responseData);
        $this->assertArrayNotHasKey('askSize', $responseData);
        $this->assertArrayNotHasKey('beta', $responseData);
        
        $this->assertEquals(213.275, $responseData['previousClose']);
        $this->assertEquals(213.275, $responseData['regularMarketPreviousClose']);
        $this->assertEquals(220.85, $responseData['dayHigh']);
        $this->assertEquals(216.58, $responseData['dayLow']);
        $this->assertEquals(3265333035008, $responseData['marketCap']);
        $this->assertEquals(88216381, $responseData['volume']);
        $this->assertEquals(218.875, $responseData['open']);
        $this->assertEquals(220.19, $responseData['ask']);
        $this->assertEquals(220.06, $responseData['bid']);
        
        $expectedPriceChange = round(((220.19 + 220.06) / 2) - 213.275, 2);
        $this->assertEquals($expectedPriceChange, $responseData['priceChange']);
    }

    public function test_get_current_stock_values_returns_empty_array_when_aapl_not_present()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $mockData = [
            'MSFT' => [
                'previousClose' => 300.00,
                'regularMarketPreviousClose' => 300.00,
                'dayHigh' => 305.00,
                'dayLow' => 298.00,
                'marketCap' => 2000000000000,
                'volume' => 50000000,
                'open' => 301.00,
                'ask' => 304.50,
                'bid' => 304.00
            ]
        ];
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andReturn($mockData);

        $this->app->instance(YhFinanceService::class, $mockService);

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([], $response->getData(true));
    }

    public function test_get_current_stock_values_returns_error_response_when_service_fails()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $exception = new \Exception('API connection failed');
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andThrow($exception);

        $this->app->instance(YhFinanceService::class, $mockService);

        Log::shouldReceive('error')
            ->once()
            ->with('Error fetching current stock values: API connection failed');

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(500, $response->getStatusCode());
        
        $responseData = $response->getData(true);
        $this->assertArrayHasKey('error', $responseData);
        $this->assertArrayHasKey('message', $responseData);
        $this->assertEquals('Failed to fetch stock values', $responseData['error']);
        $this->assertEquals('An error occurred while retrieving stock data', $responseData['message']);
    }

    public function test_get_current_stock_values_handles_empty_response_from_service()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $emptyData = [];
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andReturn($emptyData);

        $this->app->instance(YhFinanceService::class, $mockService);

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([], $response->getData(true));
    }

    public function test_price_change_calculation_is_correct()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $mockData = [
            'AAPL' => [
                'previousClose' => 100.00,
                'regularMarketPreviousClose' => 100.00,
                'dayHigh' => 105.00,
                'dayLow' => 98.00,
                'marketCap' => 1000000000000,
                'volume' => 50000000,
                'open' => 101.00,
                'ask' => 103.00,
                'bid' => 102.00
            ]
        ];
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andReturn($mockData);

        $this->app->instance(YhFinanceService::class, $mockService);

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $responseData = $response->getData(true);
        
        $expectedPriceChange = 2.5;
        $this->assertEquals($expectedPriceChange, $responseData['priceChange']);
    }
}
