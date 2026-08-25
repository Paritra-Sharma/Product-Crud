<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportProductRowJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;

    public $tries = 3;

    protected array $row;

    public function __construct(array $row)
    {
        $this->row = $row;
    }

    public function handle(): void
    {
        if (empty($this->row['name'])) {
            return;
        }

        $product = Product::updateOrCreate(
            ['name' => trim($this->row['name'])],
            ['detail' => $this->row['detail'] ?? null]
        );

        if (!empty($this->row['image_urls'])) {
            
            // Optional: If you want to clean old images when updating a product, uncomment this:
            /*
            foreach ($product->images as $oldImage) {
                Storage::disk('public')->delete($oldImage->image_path);
                $oldImage->delete();
            }
            */

            $urls = array_map('trim', explode(',', $this->row['image_urls']));
            
            foreach ($urls as $url) {
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $this->downloadAndSaveImage($product, $url);
                }
            }
        }
    }

  
    protected function downloadAndSaveImage(Product $product, string $url): void
    {
        try {
            $response = Http::timeout(15)->get($url);

            if ($response->successful()) {
                $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
                $filename = 'products/' . Str::uuid() . '.' . $extension;
                
                Storage::disk('public')->put($filename, $response->body());

                $product->images()->create([
                    'image_path' => $filename
                ]);
            } else {
                Log::warning("Image download failed with status {$response->status()} for URL: {$url}");
            }
        } catch (\Exception $e) {
            Log::error("Failed to download image {$url} for product ID {$product->id}: " . $e->getMessage());
        }
    }
}