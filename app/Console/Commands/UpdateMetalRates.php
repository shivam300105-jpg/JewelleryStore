<?php

namespace App\Console\Commands;

use App\Services\MetalPriceService;
use Illuminate\Console\Command;

class UpdateMetalRates extends Command
{
    protected $signature = 'metals:update-rates';
    protected $description = 'GoldAPI se live gold/silver/platinum rates fetch karke pricing_settings table update karta hai';

    public function handle(MetalPriceService $metalPriceService)
    {
        $this->info('Fetching live metal rates...');

        $results = $metalPriceService->updateAllRates();

        foreach ($results as $key => $value) {
            if ($value === 'failed') {
                $this->error("{$key}: fetch failed");
            } else {
                $this->info("{$key}: ₹{$value}/gram updated");
            }
        }

        return self::SUCCESS;
    }
}