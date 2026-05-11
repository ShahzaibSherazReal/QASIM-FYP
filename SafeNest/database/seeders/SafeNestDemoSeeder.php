<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Chat;
use App\Models\FraudLog;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Coupon;
use App\Models\AiChatMessage;
use App\Models\AiProductBundle;
use App\Models\Recommendation;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use App\Models\UserBrowsingHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SafeNestDemoSeeder extends Seeder
{
    /**
     * Build a stable inline SVG preview by category.
     */
    private function themedImageUrl(string $categorySlug, string $seed): string
    {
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
    }

    public function run(): void
    {
        $categories = [
            ['slug' => 'cctv-cameras', 'name' => 'CCTV Cameras', 'description' => '4K, night vision, PoE'],
            ['slug' => 'smart-locks', 'name' => 'Smart Locks', 'description' => 'Keyless entry and guest codes'],
            ['slug' => 'motion-sensors', 'name' => 'Motion Sensors', 'description' => 'PIR and mmWave coverage'],
            ['slug' => 'smart-alarms', 'name' => 'Smart Alarms', 'description' => 'Sirens and monitoring hubs'],
            ['slug' => 'smart-doorbells', 'name' => 'Smart Doorbells', 'description' => 'Two-way audio and packages'],
            ['slug' => 'ai-surveillance-kits', 'name' => 'AI Surveillance Kits', 'description' => 'Edge AI analytics bundles'],
        ];

        $sort = 0;
        foreach ($categories as $c) {
            Category::query()->updateOrCreate(
                ['slug' => $c['slug']],
                [
                    'name' => $c['name'],
                    'description' => $c['description'],
                    'sort_order' => $sort++,
                    'is_active' => true,
                ]
            );
        }

        $categoryProfiles = [
            'cctv-cameras' => [
                'prefix' => 'CCTV',
                'devices' => ['Bullet Camera', 'Dome Camera', 'Turret Camera', 'PTZ Camera'],
                'price' => [85, 420],
                'environment' => 'outdoor',
                'connectivity' => ['wired', 'wireless'],
            ],
            'smart-locks' => [
                'prefix' => 'LOCK',
                'devices' => ['Fingerprint Lock', 'Deadbolt Lock', 'Keypad Lock', 'WiFi Lock'],
                'price' => [110, 390],
                'environment' => 'indoor',
                'connectivity' => ['wireless'],
            ],
            'motion-sensors' => [
                'prefix' => 'MOT',
                'devices' => ['PIR Motion Sensor', 'mmWave Sensor', 'Dual-Tech Sensor', 'Glass Break Sensor'],
                'price' => [35, 180],
                'environment' => 'indoor',
                'connectivity' => ['wireless', 'wired'],
            ],
            'smart-alarms' => [
                'prefix' => 'ALM',
                'devices' => ['Alarm Hub', 'Siren Controller', 'Security Panel', 'Multi-Zone Alarm'],
                'price' => [120, 520],
                'environment' => 'indoor',
                'connectivity' => ['wired', 'wireless'],
            ],
            'smart-doorbells' => [
                'prefix' => 'DBL',
                'devices' => ['Video Doorbell', 'AI Doorbell', 'Battery Doorbell', 'PoE Doorbell'],
                'price' => [95, 310],
                'environment' => 'outdoor',
                'connectivity' => ['wired', 'wireless'],
            ],
            'ai-surveillance-kits' => [
                'prefix' => 'AIK',
                'devices' => ['Starter Kit', 'Perimeter Kit', 'Enterprise Kit', 'Family Safety Kit'],
                'price' => [350, 1400],
                'environment' => 'indoor',
                'connectivity' => ['wired', 'wireless'],
            ],
        ];

        $seriesWords = ['Guardian', 'Sentinel', 'WatchPro', 'SafeCore', 'VisionMax', 'SecureLink'];
        $editionWords = ['Lite', 'Plus', 'Pro', 'Ultra', 'X'];

        foreach ($categoryProfiles as $categorySlug => $profile) {
            $cat = Category::query()->where('slug', $categorySlug)->firstOrFail();
            $count = random_int(10, 15);
            $keptSkus = [];

            for ($i = 1; $i <= $count; $i++) {
                $series = $seriesWords[array_rand($seriesWords)];
                $device = $profile['devices'][array_rand($profile['devices'])];
                $edition = $editionWords[array_rand($editionWords)];
                $name = "{$series} {$device} {$edition}";
                $sku = sprintf('SN-%s-%03d', $profile['prefix'], $i);
                $slug = Str::slug("{$categorySlug}-{$series}-{$device}-{$edition}-{$i}");
                $price = random_int((int) ($profile['price'][0] * 100), (int) ($profile['price'][1] * 100)) / 100;

                $product = Product::query()->updateOrCreate(
                    ['sku' => $sku],
                    [
                        'category_id' => $cat->id,
                        'brand' => 'SafeNest',
                        'environment' => $profile['environment'],
                        'connectivity' => $profile['connectivity'][array_rand($profile['connectivity'])],
                        'name' => $name,
                        'slug' => $slug,
                        'short_description' => "Smart {$device} for reliable home and office protection.",
                        'description' => "The {$name} provides AI-ready monitoring, mobile alerts, and encrypted event history for continuous security coverage.",
                        'price' => $price,
                        'stock' => random_int(10, 120),
                        'is_featured' => $i <= 3,
                        'is_active' => true,
                        'specs' => [
                            'ai' => true,
                            'warranty_months' => [12, 24, 36][array_rand([12, 24, 36])],
                            'power_backup' => ['yes', 'no'][array_rand(['yes', 'no'])],
                        ],
                        'smart_features' => ['mobile_alerts', 'tamper_detection', 'encrypted_storage'],
                    ]
                );

                $keptSkus[] = $sku;

                ProductImage::query()->updateOrCreate(
                    ['product_id' => $product->id, 'sort_order' => 0],
                    ['url' => $this->themedImageUrl($categorySlug, $product->slug)]
                );
                ProductImage::query()->updateOrCreate(
                    ['product_id' => $product->id, 'sort_order' => 1],
                    ['url' => $this->themedImageUrl($categorySlug, $product->slug.'-2')]
                );
            }

            Product::query()
                ->where('category_id', $cat->id)
                ->where('sku', 'like', 'SN-'.$profile['prefix'].'-%')
                ->whereNotIn('sku', $keptSkus)
                ->delete();
        }

        Coupon::query()->updateOrCreate(
            ['code' => 'SAVE10'],
            [
                'type' => 'percent',
                'value' => 10,
                'min_subtotal' => 50,
                'usage_limit' => null,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => null,
                'ends_at' => null,
            ]
        );

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@safenest.test'],
            [
                'role_id' => Role::query()->where('slug', Role::ADMIN)->value('id'),
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        $support = User::query()->updateOrCreate(
            ['email' => 'support@safenest.test'],
            [
                'role_id' => Role::query()->where('slug', Role::SUPPORT)->value('id'),
                'name' => 'Jordan Support',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $consultant = User::query()->updateOrCreate(
            ['email' => 'consultant@safenest.test'],
            [
                'role_id' => Role::query()->where('slug', Role::CONSULTANT)->value('id'),
                'name' => 'Alex Consultant',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@safenest.test'],
            [
                'role_id' => Role::query()->where('slug', Role::CUSTOMER)->value('id'),
                'name' => 'Casey Customer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'notification_settings' => [
                    'order_updates' => true,
                    'promotions' => false,
                    'security_advisories' => true,
                ],
            ]
        );

        $product = Product::query()->where('category_id', Category::query()->where('slug', 'cctv-cameras')->value('id'))->latest('id')->first();
        if ($product) {
            Review::query()->updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                ],
                [
                    'rating' => 5,
                    'title' => 'Crystal clear at night',
                    'body' => 'AI motion tagging is incredibly helpful.',
                    'is_approved' => true,
                ]
            );

            Recommendation::query()->create([
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'relevance_score' => 92.5,
                'reason' => 'Viewed AI kits and outdoor cameras',
                'context' => ['source' => 'demo-seed'],
            ]);

            UserBrowsingHistory::query()->updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                    'ip_address' => '127.0.0.1',
                ],
                [
                    'view_count' => 4,
                    'viewed_at' => now()->subHours(5),
                ]
            );

            AiProductBundle::query()->updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'name' => 'Starter Smart Security Bundle',
                ],
                [
                    'confidence_score' => 87.5,
                    'reason' => 'Balanced starter bundle based on profile',
                    'product_ids' => [$product->id],
                    'meta' => ['source' => 'demo-seed'],
                ]
            );
        }

        Chat::query()->create([
            'customer_id' => $customer->id,
            'staff_id' => $support->id,
            'sender_id' => $customer->id,
            'body' => 'Hi — I need help pairing my doorbell to the hub.',
            'read_at' => now(),
        ]);

        AiChatMessage::query()->create([
            'user_id' => $customer->id,
            'role' => 'assistant',
            'message' => 'Welcome! I can help you choose the right devices for your home.',
            'meta' => ['source' => 'demo-seed'],
        ]);

        Chat::query()->create([
            'customer_id' => $customer->id,
            'staff_id' => $support->id,
            'sender_id' => $support->id,
            'body' => 'Happy to help. Please confirm the LED is blinking blue on the hub.',
            'read_at' => null,
        ]);

        FraudLog::query()->create([
            'user_id' => $customer->id,
            'order_id' => null,
            'event_type' => 'velocity_check',
            'severity' => 'high',
            'payload' => ['reason' => 'demo alert'],
            'ip_address' => '127.0.0.1',
        ]);
    }
}
