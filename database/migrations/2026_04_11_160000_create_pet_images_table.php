<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pet_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();

            $table->index(['pet_id', 'sort_order']);
        });

        $pets = DB::table('pets')
            ->select('id', 'image_url', 'created_at', 'updated_at')
            ->whereNotNull('image_url')
            ->get();

        foreach ($pets as $pet) {
            DB::table('pet_images')->insert([
                'pet_id' => $pet->id,
                'path' => $pet->image_url,
                'sort_order' => 1,
                'created_at' => $pet->created_at,
                'updated_at' => $pet->updated_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet_images');
    }
};
