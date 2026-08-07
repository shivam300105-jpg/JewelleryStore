<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Storage;

class MigrateImagesToCloudinary extends Command
{
    protected $signature = 'app:migrate-images-to-cloudinary';
    protected $description = 'Upload existing local storage images to Cloudinary and update DB records';

    public function handle()
    {
        $cloudinary = new CloudinaryService();

        // --- Product Images ---
        $this->info('Migrating product images...');
        $productImages = ProductImage::all();
        $bar = $this->output->createProgressBar($productImages->count());

        foreach ($productImages as $image) {
            // Skip if already a full URL (already migrated)
            if (str_starts_with($image->image_path, 'http')) {
                $bar->advance();
                continue;
            }

            $localPath = storage_path('app/public/' . $image->image_path);

            if (file_exists($localPath)) {
                try {
                    $url = $cloudinary->uploadFromPath($localPath, 'products');
                    $image->update(['image_path' => $url]);
                } catch (\Exception $e) {
                    $this->error("Failed for product image {$image->id}: " . $e->getMessage());
                }
            } else {
                $this->warn("File not found locally: {$image->image_path}");
            }

            $bar->advance();
        }
        $bar->finish();
        $this->newLine();

        // --- Category Images ---
        $this->info('Migrating category images...');
        $categories = Category::whereNotNull('image')->get();
        $bar2 = $this->output->createProgressBar($categories->count());

        foreach ($categories as $category) {
            if (str_starts_with($category->image, 'http')) {
                $bar2->advance();
                continue;
            }

            $localPath = storage_path('app/public/' . $category->image);

            if (file_exists($localPath)) {
                try {
                    $url = $cloudinary->uploadFromPath($localPath, 'categories');
                    $category->update(['image' => $url]);
                } catch (\Exception $e) {
                    $this->error("Failed for category {$category->id}: " . $e->getMessage());
                }
            } else {
                $this->warn("File not found locally: {$category->image}");
            }

            $bar2->advance();
        }
        $bar2->finish();
        $this->newLine();

        $this->info('Image migration complete!');
    }
}