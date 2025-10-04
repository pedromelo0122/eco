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
                Schema::create('post_offers', function (Blueprint $table) {
                        $table->id();
                        $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                        $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
                        $table->enum('status', ['pending', 'accepted', 'rejected', 'cancelled'])->default('pending');
                        $table->foreignId('status_changed_by')->nullable()->constrained('users')->nullOnDelete();
                        $table->timestamps();

                        $table->index('status');
                        $table->index(['post_id', 'buyer_id']);
                });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
                Schema::dropIfExists('post_offers');
        }
};