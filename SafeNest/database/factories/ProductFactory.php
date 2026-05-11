<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $faker = fake('en_US');
        $series = $faker->randomElement(['Guardian', 'Sentinel', 'SecureView', 'SafePoint', 'ShieldCore', 'NightWatch']);
        $device = $faker->randomElement(['Camera', 'Door Sensor', 'Alarm Hub', 'Smart Lock', 'Video Doorbell', 'Motion Detector']);
        $suffix = $faker->randomElement(['Lite', 'Pro', 'Max', 'Plus']);
        $name = "{$series} {$device} {$suffix}";
        $slugBase = Str::slug($name);
        $usage = $faker->randomElement(['homes', 'apartments', 'small offices', 'gated communities']);
        $feature = $faker->randomElement(['real-time alerts', 'AI motion detection', 'encrypted cloud backup', 'two-way audio']);

        return [
            'category_id' => Category::factory(),
            'sku' => strtoupper(Str::random(8)).$faker->unique()->numerify('###'),
            'name' => ucfirst($name),
            'slug' => "{$slugBase}-".$faker->unique()->numerify('####'),
            'short_description' => "Reliable smart security hardware built for {$usage}.",
            'description' => "This device combines durable construction, seamless mobile control, and {$feature} to improve day-to-day security operations.",
            'price' => $faker->randomFloat(2, 29, 899),
            'stock' => $faker->numberBetween(0, 120),
            'image_path' => null,
            'specs' => [
                'connectivity' => $faker->randomElement(['Wi-Fi 6', 'Ethernet', 'Zigbee']),
                'warranty_months' => $faker->randomElement([12, 24, 36]),
            ],
            'is_featured' => $faker->boolean(25),
            'is_active' => true,
        ];
    }
}
