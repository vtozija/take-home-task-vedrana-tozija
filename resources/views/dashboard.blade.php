@extends('layouts.app')

@section('title', 'Finance Dashboard')


@section('content')
<div class="relative flex items-top justify-center min-h-screen bg-gray-100 py-4 sm:pt-0">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-center pt-8 sm:justify-start sm:pt-0 mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Finance Dashboard</h1>
        </div>
        <div class="mt-8">
            <div class="mb-4">
                <button id="refresh-btn"
                    style="width: 35px;"
                    class="flex items-center justify-center rounded-full bg-white border hover:bg-gray-200 transition"
                    aria-label="Refresh data"
                    title="Refresh data">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-black"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.05 11a8.962 8.962 0 0115.9-2M20 4v5h-5" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.95 13a8.962 8.962 0 01-15.9 2M4 20v-5h5" />
                    </svg>
                </button>
            </div>
            
            <!-- Stock Data Display -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg p-6">
                <div class="bg-white rounded-lg shadow-md p-6 max-w-sm mx-auto">
                    <div class="text-left">
                        <div class="text-lg font-semibold text-black">^IXIC</div>
                        <div class="text-sm text-gray-600 mb-2">Nasdaq GIDS</div>
                        <div class="flex items-center justify-between">
                            <div id="stock-price" class="text-3xl font-bold text-black">
                                {{ $data['regularMarketPreviousClose'] }}
                            </div>
                            <div id="stock-change" class="{{ isset($data['previousCloseAmount']) && $data['previousCloseAmount'] >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                {{ $data['previousCloseAmount'] >= 0 ? '+' : '-' }}
                                {{ number_format($data['previousCloseAmount'], 2) }}
                                ({{ $data['previousClosePercentage'] >= 0 ? '+' : '' }}
                                {{ number_format($data['previousClosePercentage'], 2) }}%)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let spinInterval = null;
    let angle = 0;

    $(document).ready(function() {
        function startSpinning($element) {
            stopSpinning(); 

            spinInterval = setInterval(() => {
                angle = (angle + 6) % 360;
                $element.css('transform', 'rotate(' + angle + 'deg)');
            }, 16);
        }

        function stopSpinning() {
            if (spinInterval) {
                clearInterval(spinInterval);
                spinInterval = null;
            }
            angle = 0;
            $('#refresh-btn svg').css('transform', 'rotate(0deg)');
        }

        function fetchStockValues() {
            const $icon = $('#refresh-btn svg');
            startSpinning($icon);

            $.ajax({
                url: '/api/get-stock-values',
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function(response) {
                    console.log('Stock data received:', response);

                    const stockData = response['AAPL'];

                    if (!stockData) {
                        alert('No stock data found in response.');
                        return;
                    }

                    const currentValue = parseFloat(stockData.regularMarketPreviousClose) || 0;
                    const previousValue = parseFloat(stockData.previousClose) || 0;

                    let percentageChange = 0;
                    if (previousValue > 0) {
                        percentageChange = ((currentValue - previousValue) / previousValue) * 100;
                    }

                    const amountChange = currentValue - previousValue;

                    const price = currentValue.toFixed(2);
                    const change = amountChange.toFixed(2);
                    const changePercent = percentageChange.toFixed(2);

                    const isPositive = percentageChange >= 0;
                    const changeColor = isPositive ? 'text-green-600' : 'text-red-600';
                    const changeSign = isPositive ? '+' : '';

                    $('#stock-price').text(parseFloat(price).toLocaleString());
                    $('#stock-change')
                        .removeClass('text-green-600 text-red-600')
                        .addClass(changeColor)
                        .text(`${changeSign}${change} (${changeSign}${changePercent}%)`);
                        stopSpinning();
                },
                error: function(xhr, status, error) {
                    stopSpinning();
                    alert("Failed to fetch stock data. Please try again.");
                }
            });
        }

        $('#refresh-btn').on('click', function () {
            fetchStockValues();
        });

    });
</script>
@endsection


