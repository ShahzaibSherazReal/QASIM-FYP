<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class NormalizeProductEnglishCommand extends Command
{
    protected $signature = 'catalog:normalize-english {--force-featured : Also normalize featured products}';

    protected $description = 'Normalize product names and descriptions to clear English text';

    public function handle(): int
    {
        $updated = 0;
        $forceFeatured = (bool) $this->option('force-featured');

        Product::query()
            ->with('category')
            ->orderBy('id')
            ->chunkById(100, function ($products) use (&$updated, $forceFeatured): void {
                foreach ($products as $product) {
                    if ($product->is_featured && ! $forceFeatured) {
                        continue;
                    }

                    $category = $product->category?->name ?? 'Smart Security';
                    $deviceLabel = match ($product->category?->slug) {
                        'cctv-cameras' => '4K Security Camera',
                        'smart-locks' => 'Smart Door Lock',
                        'motion-sensors' => 'Motion Sensor',
                        'smart-alarms' => 'Alarm Hub',
                        'smart-doorbells' => 'Video Doorbell',
                        'ai-surveillance-kits' => 'AI Surveillance Kit',
                        default => 'Security Device',
                    };

                    $newName = "{$category} {$deviceLabel} #{$product->id}";
                    $newShort = "Professional {$deviceLabel} designed for reliable daily protection.";
                    $newDescription = "Built for modern security needs, this {$deviceLabel} offers dependable performance, fast setup, and seamless app-based monitoring.";

                    $product->update([
                        'name' => $newName,
                        'short_description' => $newShort,
                        'description' => $newDescription,
                    ]);

                    $updated++;
                }
            });

        $this->info("English normalization complete. Updated {$updated} products.");
        $this->line('Tip: run with --force-featured to rewrite featured catalog cards too.');

        return self::SUCCESS;
    }
}
