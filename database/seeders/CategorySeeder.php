<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
$categories = [
    ['name' => 'Necklaces', 'image_id' => '29038003'],
    ['name' => 'Rings', 'image_id' => '14058109'],
    ['name' => 'Earrings', 'image_id' => '13595793'],
    ['name' => 'Bangles', 'image_id' => '35059564'],
    ['name' => 'Bracelets', 'image_id' => '8184263'],
    ['name' => 'Chains', 'image_id' => '29038006'],
    ['name' => 'Mangalsutra', 'image_id' => '29038006'],
];

        foreach ($categories as $cat) {
            $imagePath = $this->downloadImage($cat['image_id'], 'categories');

            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']) . '-' . uniqid(),
                'image' => $imagePath,
                'is_active' => true,
            ]);
        }
    }

    public function downloadImage(string $photoId, string $folder): ?string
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