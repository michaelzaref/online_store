<?php

namespace App\Console\Commands;

use App\Support\ImageOptimizer;
use Illuminate\Console\Command;

class OptimizeStoreImages extends Command
{
    protected $signature = 'images:optimize {--fresh : Rebuild all WebP variants}';

    protected $description = 'Generate WebP and responsive variants for storage images';

    public function handle(): int
    {
        if ($this->option('fresh')) {
            $disk = \Illuminate\Support\Facades\Storage::disk('public');
            foreach ($disk->allFiles() as $file) {
                if (preg_match('/\.webp$/i', $file)) {
                    $disk->delete($file);
                }
            }
            $this->info('Removed existing WebP variants.');
        }

        $count = ImageOptimizer::optimizeDirectory();

        $this->info("Optimized {$count} image(s).");

        return self::SUCCESS;
    }
}
