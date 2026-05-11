<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:seed-catalog', function () {
    $categories = [
        [
            'slug' => 'cctv-cameras',
            'name' => 'CCTV Cameras',
            'description' => '4K, night vision, PoE',
            'prefix' => 'CCTV',
            'devices' => ['Bullet Camera', 'Dome Camera', 'Turret Camera', 'PTZ Camera'],
            'price_min' => 90,
            'price_max' => 450,
            'environment' => 'outdoor',
            'connectivity' => ['wired', 'wireless'],
        ],
        [
            'slug' => 'smart-locks',
            'name' => 'Smart Locks',
            'description' => 'Keyless entry and guest codes',
            'prefix' => 'LOCK',
            'devices' => ['Fingerprint Lock', 'Deadbolt Lock', 'Keypad Lock', 'WiFi Lock'],
            'price_min' => 120,
            'price_max' => 390,
            'environment' => 'indoor',
            'connectivity' => ['wireless'],
        ],
        [
            'slug' => 'motion-sensors',
            'name' => 'Motion Sensors',
            'description' => 'PIR and mmWave coverage',
            'prefix' => 'MOT',
            'devices' => ['PIR Sensor', 'mmWave Sensor', 'Dual-Tech Sensor', 'Motion Detector'],
            'price_min' => 35,
            'price_max' => 180,
            'environment' => 'indoor',
            'connectivity' => ['wired', 'wireless'],
        ],
        [
            'slug' => 'smart-alarms',
            'name' => 'Smart Alarms',
            'description' => 'Sirens and monitoring hubs',
            'prefix' => 'ALM',
            'devices' => ['Alarm Hub', 'Siren Controller', 'Security Panel', 'Multi-Zone Alarm'],
            'price_min' => 130,
            'price_max' => 520,
            'environment' => 'indoor',
            'connectivity' => ['wired', 'wireless'],
        ],
        [
            'slug' => 'smart-doorbells',
            'name' => 'Smart Doorbells',
            'description' => 'Two-way audio and packages',
            'prefix' => 'DBL',
            'devices' => ['Video Doorbell', 'AI Doorbell', 'Battery Doorbell', 'PoE Doorbell'],
            'price_min' => 95,
            'price_max' => 320,
            'environment' => 'outdoor',
            'connectivity' => ['wired', 'wireless'],
        ],
        [
            'slug' => 'ai-surveillance-kits',
            'name' => 'AI Surveillance Kits',
            'description' => 'Edge AI analytics bundles',
            'prefix' => 'AIK',
            'devices' => ['Starter Kit', 'Perimeter Kit', 'Enterprise Kit', 'Family Safety Kit'],
            'price_min' => 380,
            'price_max' => 1400,
            'environment' => 'indoor',
            'connectivity' => ['wired', 'wireless'],
        ],
    ];

    $seriesNames = ['Guardian', 'Sentinel', 'SecureLink', 'VisionMax', 'SafeCore', 'WatchPro'];
    $editions = ['Lite', 'Plus', 'Pro', 'Ultra', 'X'];

    $imageUrl = function (string $categorySlug, string $seed): string {
        $labels = [
            'cctv-cameras' => 'CCTV Camera',
            'smart-locks' => 'Smart Lock',
            'motion-sensors' => 'Motion Sensor',
            'smart-alarms' => 'Smart Alarm',
            'smart-doorbells' => 'Smart Doorbell',
            'ai-surveillance-kits' => 'AI Surveillance Kit',
        ];
        $lock = abs(crc32($seed)) % 100000;
        $hue = $lock % 360;
        $label = $labels[$categorySlug] ?? 'Security Device';
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="hsl({$hue}, 68%, 22%)" />
      <stop offset="100%" stop-color="hsl({$hue}, 62%, 14%)" />
    </linearGradient>
  </defs>
  <rect width="1200" height="800" fill="url(#bg)" />
  <circle cx="980" cy="130" r="180" fill="hsla({$hue}, 90%, 65%, 0.22)" />
  <rect x="85" y="590" width="1030" height="120" rx="18" fill="hsla(0, 0%, 100%, 0.10)" />
  <text x="110" y="665" fill="#ffffff" font-family="Arial, sans-serif" font-size="54" font-weight="700">{$label}</text>
  <text x="110" y="725" fill="hsla(0,0%,100%,0.80)" font-family="Arial, sans-serif" font-size="28">SafeNest Security Collection</text>
</svg>
SVG;

        return 'data:image/svg+xml,'.rawurlencode($svg);
    };

    foreach ($categories as $index => $cfg) {
        $category = Category::query()->updateOrCreate(
            ['slug' => $cfg['slug']],
            [
                'name' => $cfg['name'],
                'description' => $cfg['description'],
                'sort_order' => $index,
                'is_active' => true,
            ]
        );

        for ($i = 1; $i <= 10; $i++) {
            $series = $seriesNames[array_rand($seriesNames)];
            $device = $cfg['devices'][array_rand($cfg['devices'])];
            $edition = $editions[array_rand($editions)];
            $name = "{$series} {$device} {$edition}";
            $sku = sprintf('SN-%s-%03d', $cfg['prefix'], $i);
            $slug = Str::slug($cfg['slug'].'-'.$name.'-'.$i);
            $price = random_int($cfg['price_min'] * 100, $cfg['price_max'] * 100) / 100;

            $product = Product::query()->updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'brand' => 'SafeNest',
                    'environment' => $cfg['environment'],
                    'connectivity' => $cfg['connectivity'][array_rand($cfg['connectivity'])],
                    'name' => $name,
                    'slug' => $slug,
                    'short_description' => 'Smart security product for reliable daily protection.',
                    'description' => "Professional-grade {$device} with app alerts, encrypted storage, and AI-ready monitoring.",
                    'price' => $price,
                    'stock' => random_int(15, 120),
                    'is_featured' => $i <= 2,
                    'is_active' => true,
                    'specs' => ['ai' => true, 'warranty_months' => 24],
                    'smart_features' => ['mobile_alerts', 'tamper_detection', 'encrypted_storage'],
                ]
            );

            ProductImage::query()->updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 0],
                ['url' => $imageUrl($cfg['slug'], $product->slug)]
            );
        }
    }

    \Illuminate\Support\Facades\Cache::forget('home:categories');
    \Illuminate\Support\Facades\Cache::forget('home:featured_products');

    $this->info('Catalog created: 6 categories, 10 products each.');
})->purpose('Create required categories and ten products each');

Artisan::command('admin:refresh-product-images', function () {
    $labels = [
        'cctv-cameras' => 'CCTV Camera',
        'smart-locks' => 'Smart Lock',
        'motion-sensors' => 'Motion Sensor',
        'smart-alarms' => 'Smart Alarm',
        'smart-doorbells' => 'Smart Doorbell',
        'ai-surveillance-kits' => 'AI Surveillance Kit',
    ];

    $toSvgDataUrl = function (string $categorySlug, string $seed) use ($labels): string {
        $lock = abs(crc32($seed)) % 100000;
        $hue = $lock % 360;
        $label = $labels[$categorySlug] ?? 'Security Device';
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="hsl({$hue}, 68%, 22%)" />
      <stop offset="100%" stop-color="hsl({$hue}, 62%, 14%)" />
    </linearGradient>
  </defs>
  <rect width="1200" height="800" fill="url(#bg)" />
  <circle cx="980" cy="130" r="180" fill="hsla({$hue}, 90%, 65%, 0.22)" />
  <rect x="85" y="590" width="1030" height="120" rx="18" fill="hsla(0, 0%, 100%, 0.10)" />
  <text x="110" y="665" fill="#ffffff" font-family="Arial, sans-serif" font-size="54" font-weight="700">{$label}</text>
  <text x="110" y="725" fill="hsla(0,0%,100%,0.80)" font-family="Arial, sans-serif" font-size="28">SafeNest Security Collection</text>
</svg>
SVG;

        return 'data:image/svg+xml,'.rawurlencode($svg);
    };

    $updated = 0;
    ProductImage::query()->with('product.category')->chunkById(100, function ($images) use (&$updated, $toSvgDataUrl): void {
        foreach ($images as $img) {
            $slug = $img->product?->category?->slug;
            $seed = ($img->product?->slug ?? 'security').'-'.$img->sort_order;
            $img->update([
                'url' => $toSvgDataUrl((string) $slug, $seed),
            ]);
            $updated++;
        }
    });

    $this->info("Updated {$updated} product images to themed security photos.");
})->purpose('Refresh all product images with security/technology themed photos');
