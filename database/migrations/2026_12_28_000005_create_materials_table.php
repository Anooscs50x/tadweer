<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('address_id')->constrained()->restrictOnDelete();
            $table->string('title', 100);
            $table->text('description');
            $table->string('dimensions', 60)->nullable();
            $table->enum('item_condition', ['good', 'fair', 'needs_repair']);
            $table->unsignedInteger('quantity');
            $table->string('unit', 30);
            $table->enum('offer_type', ['sale', 'donation']);
            $table->decimal('price', 8, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'rejected', 'closed'])->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
