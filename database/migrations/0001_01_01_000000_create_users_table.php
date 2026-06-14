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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->unique()->nullable();
            $table->string('phone', 20)->unique();
            $table->string('password');
            $table->enum('location_area', ['شمال غزة', 'غزة', 'الوسطى', 'خان يونس', 'رفح']);
            $table->string('neighborhood', 100)->nullable();
            $table->integer('points_balance')->default(50);
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->integer('total_ratings')->default(0);
            $table->integer('successful_barters')->default(0);
            $table->integer('failed_barters')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_banned')->default(false);
            $table->text('ban_reason')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            
            $table->index('phone');
            $table->index('location_area');
            $table->index('points_balance');
            $table->index('rating_avg');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
