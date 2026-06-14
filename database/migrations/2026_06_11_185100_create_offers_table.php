<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('offered_by')->constrained('users')->cascadeOnDelete();
            $table->text('offered_items_details');
            $table->integer('offered_points')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected', 'countered', 'expired'])->default('pending');
            $table->foreignId('parent_offer_id')->nullable()->constrained('offers')->nullOnDelete();
            $table->text('counter_offer_details')->nullable();
            $table->boolean('viewed_by_seller')->default(false);
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            
            $table->index('item_id');
            $table->index('offered_by');
            $table->index('status');
            $table->index('created_at');
            $table->index('parent_offer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};