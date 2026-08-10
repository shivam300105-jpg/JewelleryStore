<?php

namespace App\Services;

use App\Models\PricingSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetalPriceService
{
    // GoldAPI symbol => pricing_settings ka key jo update hoga
    protected array $symbolMap = [
        'XAU' => 'metal_rate_gold',
        'XAG' => 'metal_rate_silver',
        'XPT' => 'metal_rate_platinum',
    ];

    public function fetchMetalPrice(string $symbol): ?array
    {
        try {
            $response = Http::withHeaders([
                'x-access-token' => config('services.goldapi.key'),
            ])->get("https://www.goldapi.io/api/{$symbol}/INR");

            if ($response->failed()) {
                Log::error("GoldAPI fetch failed for {$symbol}: " . $response->body());
                return null;
            }

            $data = $response->json();

            return [
                'price_gram_24k' => $data['price_gram_24k'] ?? null,
                'price_gram_22k' => $data['price_gram_22k'] ?? null,
                'change'         => $data['ch'] ?? 0,
                'change_percent' => $data['chp'] ?? 0,
            ];
        } catch (\Exception $e) {
            Log::error("GoldAPI exception for {$symbol}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Live rates fetch karke pricing_settings table update karta hai.
     * Gold/Silver ke liye price_gram_24k use hota hai, Platinum ke liye bhi wahi field aata hai GoldAPI se.
     */
    public function updateAllRates(): array
    {
        $results = [];

        foreach ($this->symbolMap as $symbol => $settingKey) {
            $priceData = $this->fetchMetalPrice($symbol);

            if ($priceData && $priceData['price_gram_24k']) {
                PricingSetting::updateOrCreate(
                    ['key' => $settingKey],
                    [
                        'label' => ucfirst(str_replace('metal_rate_', '', $settingKey)) . ' Rate (per gram, live)',
                        'value' => $priceData['price_gram_24k'],
                    ]
                );
                $results[$settingKey] = $priceData['price_gram_24k'];
            } else {
                $results[$settingKey] = 'failed';
            }
        }

        return $results;
    }
}