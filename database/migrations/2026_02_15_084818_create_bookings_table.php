<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('performance_id')->constrained()->onDelete('cascade');
            $table->datetime('booking_date');
            $table->decimal('total_price', 8, 2);
            $table->string('status')->default('active'); // active, cancelled
            $table->timestamps();

            $table->index('user_id');
            $table->index('performance_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
