<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 200);
            $table->text('description');
            $table->boolean('is_service')->default(false);
            $table->integer('requested_points');
            $table->integer('quantity_available')->default(1);
            $table->integer('remaining_quantity')->default(1);
            $table->enum('condition', ['جديد', 'مثل جديد', 'جيد', 'مقبول'])->default('جيد');
            $table->json('images')->nullable();
            $table->enum('status', ['available', 'pending', 'bartered', 'expired', 'removed'])->default('available');
            $table->integer('views_count')->default(0);
            $table->integer('offers_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            
            $table->index('seller_id');
            $table->index('category_id');
            $table->index('status');
            $table->index('requested_points');
            $table->index('created_at');
            $table->fullText(['name', 'description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
