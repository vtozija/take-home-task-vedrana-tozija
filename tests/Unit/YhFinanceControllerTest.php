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

    public function test_get_current_stock_values_returns_successful_response()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $expectedData = [
            'symbol' => 'AAPL',
            'price' => 150.25,
            'change' => 2.50,
            'changePercent' => 1.69
        ];
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andReturn($expectedData);

        $this->app->instance(YhFinanceService::class, $mockService);

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals($expectedData, $response->getData(true));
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
        $this->assertEquals($emptyData, $response->getData(true));
    }

    public function test_get_current_stock_values_handles_complex_data_structure()
    {
        $mockService = Mockery::mock(YhFinanceService::class);
        $complexData = [
            'symbol' => 'AAPL',
            'price' => 150.25,
            'change' => 2.50,
            'changePercent' => 1.69,
            'marketCap' => '2.5T',
            'volume' => 50000000,
            'high' => 152.00,
            'low' => 148.50,
            'open' => 149.75,
            'previousClose' => 147.75
        ];
        
        $mockService->shouldReceive('getCurrentStockValues')
            ->once()
            ->andReturn($complexData);

        $this->app->instance(YhFinanceService::class, $mockService);

        $controller = new YhFinanceController();
        $response = $controller->getCurrentStockValues();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals($complexData, $response->getData(true));
        $this->assertArrayHasKey('symbol', $response->getData(true));
        $this->assertArrayHasKey('price', $response->getData(true));
        $this->assertEquals('AAPL', $response->getData(true)['symbol']);
        $this->assertEquals(150.25, $response->getData(true)['price']);
    }
}
