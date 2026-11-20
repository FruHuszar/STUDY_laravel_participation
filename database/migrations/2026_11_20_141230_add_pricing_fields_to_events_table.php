<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('early_bird_price', 10, 2)->default(0);
            $table->decimal('price_multiplier', 8, 2)->default(1.00);
            $table->dateTime('early_bird_until')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'early_bird_price',
                'price_multiplier',
                'early_bird_until',
            ]);
        });
    }
};