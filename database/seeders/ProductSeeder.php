<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        if ($categories->isEmpty()) {
            $this->command->warn('Pehle CategorySeeder chalao.');
            return;
        }

        // Har category ki apni UNIQUE images — koi bhi ID do baar kahi bhi use nahi hui
        $categoryData = [
            'Necklaces' => [
                'images' => ['29038003', '29038006', '31741017', '4735892', '4735885'],
                'names' => ['Royal Kundan Necklace', 'Temple Design Choker', 'Layered Gold Necklace', 'Diamond Pendant Necklace', 'Antique Necklace Set'],
            ],
            'Rings' => [
                'images' => ['14058109', '12320902', '1616096', '6165'],
                'names' => ['Diamond Solitaire Ring', 'Classic Gold Band Ring', 'Ruby Gemstone Ring', 'Statement Cocktail Ring'],
            ],
            'Earrings' => [
                'images' => ['13595793', '12144990', '20858959'],
                'names' => ['Antique Gold Jhumka', 'Diamond Stud Earrings', 'Gold Hoop Earrings'],
            ],
            'Bangles' => [
                'images' => ['35059564', '4155254'],
                'names' => ['Polki Bridal Bangles', 'Antique Gold Bangles'],
            ],
            'Bracelets' => [
                'images' => ['12194316', '8184263'],
                'names' => ['Gold Chain Bracelet', 'Diamond Tennis Bracelet'],
            ],
            'Chains' => [
                'images' => ['27357190', '9173459'],
                'names' => ['South Indian Long Chain', 'Rope Design Chain'],
            ],
            'Mangalsutra' => [
                'images' => ['8774780', '14579309'],
                'names' => ['Traditional Mangalsutra', 'Designer Mangalsutra'],
            ],
        ];

        $metals = [
            ['metal' => 'Gold', 'purity' => '22K'],
            ['metal' => 'Gold', 'purity' => '18K'],
            ['metal' => 'White Gold', 'purity' => '18K'],
            ['metal' => 'Rose Gold', 'purity' => '18K'],
        ];

        $featuredCount = 0;

        foreach ($categoryData as $categoryName => $data) {
            $category = $categories->get($categoryName);
            if (!$category) continue;

            foreach ($data['images'] as $index => $imageId) {
                $name = $data['names'][$index];
                $metalInfo = $metals[array_rand($metals)];
                $weight = round(mt_rand(30, 450) / 10, 1);
                $making = mt_rand(1000, 9000);
                $price = mt_rand(15000, 195000);

                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name) . '-' . uniqid(),
                    'description' => "Exquisite {$name} crafted with precision. Made from {$metalInfo['purity']} {$metalInfo['metal']}, this piece combines traditional craftsmanship with timeless elegance.",
                    'sku' => 'JW-' . strtoupper(Str::random(6)),
                    'metal_type' => $metalInfo['metal'],
                    'purity' => $metalInfo['purity'],
                    'weight_grams' => $weight,
                    'making_charges' => $making,
                    'price' => $price,
                    'discount_price' => rand(0, 1) ? round($price * 0.9) : null,
                    'stock' => rand(2, 30),
                    'is_featured' => $featuredCount < 4,
                    'is_active' => true,
                ]);
                $featuredCount++;

                $imagePath = $this->downloadImage($imageId, 'products');

                if ($imagePath) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'is_primary' => true,
                    ]);
                }
            }

            $this->command->info("{$categoryName}: " . count($data['images']) . " unique products created.");
        }
    }

    private function downloadImage(string $photoId, string $folder): ?string
    {
        try {
            $url = "https://images.pexels.com/photos/{$photoId}/pexels-photo-{$photoId}.jpeg?w=800";
            $response = Http::timeout(20)->get($url);

            if ($response->successful()) {
                $filename = $folder . '/' . uniqid() . '.jpg';
                Storage::disk('public')->put($filename, $response->body());
                return $filename;
            }

            Log::warning("Image download failed for ID '{$photoId}'. Status: " . $response->status());
        } catch (\Exception $e) {
            Log::error("Image download exception for '{$photoId}': " . $e->getMessage());
        }

        return null;
    }
}