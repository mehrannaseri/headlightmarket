<?php

/** @var Factory $factory */

use App\Models\Banner;
use App\Models\File;
use App\Models\Price;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| This directory should contain each of the model factory definitions for
| your application. Factories provide a convenient way to generate new
| model instances for testing / seeding your application's database.
|
*/

$factory->define(User::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'mobile' => $faker->phoneNumber,
        'mobile_verified_at' => now(),
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'remember_token' => Str::random(10),
    ];
});
$factory->define(Category::class, function(Faker $faker){
    return [
        'title' => $faker->title,
    ];
});

$factory->define(Product::class, function(Faker $faker){
    return [
        'category_id' => $faker->randomElement([1,2,3,4,5]),
        'name' => $faker->title,
        'detail' => $faker->text,
    ];
});

$factory->define(File::class, function(Faker $faker){
    return [
        'title' => $faker->title,
        'url' => $faker->imageUrl(),
        'model_type' => $faker->randomElement(['App\Models\Product', 'App\Models\Category']),
        'model_id' => rand(1,50),
    ];
});

$factory->define(Price::class, function(Faker $faker){
    return [
        'product_id' => factory(Product::class)->create()->id,
        'value' => $faker->numberBetween(1000, 1000000),
        'start_at' => Carbon::now(),
    ];
});

$factory->define(Banner::class, function(Faker $faker){
    return [
        'file_id' => factory(File::class)->create()->id,
        'alternate' => $faker->name,
        'type'  => $faker->randomElement(['slide', 'banner']),
    ];
});

