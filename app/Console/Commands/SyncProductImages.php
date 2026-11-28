<?php

namespace App\Console\Commands;

use App\Models\Banner;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SyncProductImages extends Command
{
    protected $signature = 'store:sync-product-images';

    protected $description = 'Map product image files on the public disk to products and refresh the hero banner';

    public function handle(): int
    {
        $map = [
            'Submariner Date' => 'products/submariner.jpg',
            'Speedmaster Moonwatch' => 'products/speedmaster.jpg',
            'Carrera Chronograph' => 'products/carrera.jpg',
            'Prospex Diver' => 'products/prospex.jpg',
            'G-Shock GA-2100' => 'products/gshock.jpg',
            'PRX Powermatic 80' => 'products/prx.jpg',
            'Datejust 36' => 'products/datejust.jpg',
            'Seamaster Aqua Terra' => 'products/seamaster.jpg',
            'Formula 1' => 'products/formula1.jpg',
            'Presage Cocktail Time' => 'products/presage.jpg',
            'Edifice Smart' => 'products/edifice.jpg',
            'Gentleman Powermatic 80' => 'products/gentleman.jpg',
        ];

        foreach ($map as $name => $path) {
            if (! Storage::disk('public')->exists($path)) {
                $this->warn("Missing file: {$path}");
                continue;
            }

            $product = Product::query()->where('name', $name)->first();
            if (! $product) {
                $this->warn("Product not found: {$name}");
                continue;
            }

            $image = $product->images()->where('is_primary', true)->first();
            if ($image) {
                $image->update(['path' => $path, 'alt' => $name]);
            } else {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt' => $name,
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }

            $this->info("Linked {$name} → {$path}");
        }

        if (Storage::disk('public')->exists('banners/hero.jpg')) {
            $banner = Banner::query()->where('position', 'hero')->orderByDesc('id')->first()
                ?? Banner::query()->first();

            if ($banner) {
                $banner->update(['image' => 'banners/hero.jpg', 'is_active' => true]);
                $this->info('Hero banner image updated.');
            } else {
                Banner::create([
                    'title' => 'Find your next watch',
                    'subtitle' => 'Browse listings from trusted sellers with buyer protection.',
                    'button_text' => 'Search',
                    'link' => '/products',
                    'image' => 'banners/hero.jpg',
                    'position' => 'hero',
                    'is_active' => true,
                    'sort_order' => 0,
                ]);
                $this->info('Hero banner created.');
            }
        }

        return self::SUCCESS;
    }
}
