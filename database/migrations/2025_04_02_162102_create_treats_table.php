<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('treats', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('calories');
            $table->decimal('fat', 5, 1);
            $table->integer('carbs');
            $table->decimal('protein', 5, 1);
            $table->integer('sodium');
            $table->string('calcium');
            $table->string('iron');
            $table->timestamps();
        });

        // Seed the treats table with initial data
        $treats = [
            [
                'name' => 'Frozen Yogurt',
                'calories' => 159,
                'fat' => 6.0,
                'carbs' => 24,
                'protein' => 4.0,
                'sodium' => 87,
                'calcium' => '14%',
                'iron' => '1%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ice Cream Sandwich',
                'calories' => 237,
                'fat' => 9.0,
                'carbs' => 37,
                'protein' => 4.3,
                'sodium' => 129,
                'calcium' => '8%',
                'iron' => '1%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eclair',
                'calories' => 262,
                'fat' => 16.0,
                'carbs' => 23,
                'protein' => 6.0,
                'sodium' => 337,
                'calcium' => '6%',
                'iron' => '7%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cupcake',
                'calories' => 305,
                'fat' => 3.7,
                'carbs' => 67,
                'protein' => 4.3,
                'sodium' => 413,
                'calcium' => '3%',
                'iron' => '8%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gingerbread',
                'calories' => 356,
                'fat' => 16.0,
                'carbs' => 49,
                'protein' => 3.9,
                'sodium' => 327,
                'calcium' => '7%',
                'iron' => '16%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jelly Bean',
                'calories' => 375,
                'fat' => 0.0,
                'carbs' => 94,
                'protein' => 0.0,
                'sodium' => 50,
                'calcium' => '0%',
                'iron' => '0%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lollipop',
                'calories' => 392,
                'fat' => 0.2,
                'carbs' => 98,
                'protein' => 0.0,
                'sodium' => 38,
                'calcium' => '0%',
                'iron' => '2%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Honeycomb',
                'calories' => 408,
                'fat' => 3.2,
                'carbs' => 87,
                'protein' => 6.5,
                'sodium' => 562,
                'calcium' => '0%',
                'iron' => '45%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Donut',
                'calories' => 452,
                'fat' => 25.0,
                'carbs' => 51,
                'protein' => 4.9,
                'sodium' => 326,
                'calcium' => '2%',
                'iron' => '22%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KitKat',
                'calories' => 518,
                'fat' => 26.0,
                'carbs' => 65,
                'protein' => 7.0,
                'sodium' => 54,
                'calcium' => '12%',
                'iron' => '6%',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('treats')->insert($treats);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treats');
    }
};
