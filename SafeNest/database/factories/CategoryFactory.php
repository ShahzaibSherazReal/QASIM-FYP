<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $faker = fake('en_US');
        $name = $faker->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name.'-'.$faker->unique()->numerify('###')),
            'description' => $faker->sentence(10),
            'sort_order' => $faker->numberBetween(0, 50),
            'is_active' => true,
        ];
    }
}
