<?php

namespace Database\Seeders;

use App\Models\FeatureImage;
use Illuminate\Database\Seeder;

class FeatureImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->quotes() as $quote => $label) {
            FeatureImage::query()->firstOrCreate(
                ['quote' => $quote],
                ['alt' => $label],
            );
        }
    }

    /** @return array<string, string> */
    private function quotes(): array
    {
        return [
            'primary_feature' => __('Primary feature image'),
            'secondary_feature' => __('Secondary feature image'),
            'quote_background' => __('Quote background image'),
        ];
    }
}
