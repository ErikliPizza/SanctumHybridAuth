<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TreatsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Base treat names that will be used with variations
        $baseTreatNames = [
            'Frozen Yogurt', 'Ice Cream', 'Eclair', 'Cupcake', 'Gingerbread',
            'Jelly Bean', 'Lollipop', 'Honeycomb', 'Donut', 'KitKat',
            'Chocolate', 'Cookie', 'Brownie', 'Muffin', 'Caramel',
            'Pudding', 'Tart', 'Candy', 'Pastry', 'Truffle'
        ];

        // Flavors and variants to combine with base names
        $flavors = [
            'Chocolate', 'Vanilla', 'Strawberry', 'Blueberry', 'Raspberry',
            'Mint', 'Coconut', 'Lemon', 'Orange', 'Apple', 'Cherry',
            'Almond', 'Hazelnut', 'Caramel', 'Peanut Butter', 'Cinnamon',
            'Banana', 'Pumpkin', 'Dark Chocolate', 'White Chocolate'
        ];

        $variants = [
            'Supreme', 'Deluxe', 'Classic', 'Special', 'Mini',
            'Giant', 'Crispy', 'Soft', 'Chewy', 'Nutty', 'Creamy',
            'Swirl', 'Filled', 'Glazed', 'Double', 'Triple',
            'Original', 'Traditional', 'Homestyle', 'Gourmet'
        ];

        $treats = [];
        $count = 0;
        $batchSize = 500; // Insert in batches for better performance

        // Generate at least 3000 records
        while ($count < 3000) {
            // Generate a unique treat name by combining base name with flavor/variant
            $baseName = $baseTreatNames[array_rand($baseTreatNames)];

            // Randomly decide how to combine the name elements
            $nameType = rand(0, 3);
            switch ($nameType) {
                case 0:
                    $name = $flavors[array_rand($flavors)] . ' ' . $baseName;
                    break;
                case 1:
                    $name = $baseName . ' ' . $variants[array_rand($variants)];
                    break;
                case 2:
                    $name = $flavors[array_rand($flavors)] . ' ' . $baseName . ' ' . $variants[array_rand($variants)];
                    break;
                case 3:
                default:
                    $name = $baseName;
            }

            // Add a number suffix to ensure uniqueness if needed
            if (rand(0, 5) == 0) {
                $name .= ' #' . rand(1, 99);
            }

            // Create a treat with random nutritional values
            $treats[] = [
                'name' => $name,
                'calories' => rand(50, 800),
                'fat' => rand(0, 300) / 10, // Decimal with 1 precision
                'carbs' => rand(0, 150),
                'protein' => rand(0, 200) / 10, // Decimal with 1 precision
                'sodium' => rand(0, 800),
                'calcium' => rand(0, 50) . '%',
                'iron' => rand(0, 70) . '%',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            // Insert in batches for better performance
            if (count($treats) >= $batchSize) {
                DB::table('treats')->insert($treats);
                $treats = [];
            }
        }

        // Insert any remaining treats
        if (count($treats) > 0) {
            DB::table('treats')->insert($treats);
        }

        $this->command->info('Successfully seeded ' . $count . ' treats!');
    }
}
