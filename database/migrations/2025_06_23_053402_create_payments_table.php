<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('front_users')->onDelete('cascade');
            $table->string('deal_id'); // or foreignId if deals are in DB
            $table->date('date');
            $table->string('type')->default('Online'); // e.g., Online, Transfer Bank
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['Success', 'Canceled'])->default('Success');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
