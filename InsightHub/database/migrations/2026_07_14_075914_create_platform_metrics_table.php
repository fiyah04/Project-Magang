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
        Schema::create('platform_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('title')->nullable();
            $table->date('publish_date')->nullable();
            $table->string('content_type')->nullable();
            $table->string('url')->nullable();
            $table->integer('views')->default(0);
            $table->integer('interactions')->default(0)->nullable();
            $table->integer('likes')->default(0)->nullable();
            $table->integer('comments')->default(0)->nullable();
            $table->integer('subscribers')->default(0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_metrics');
    }
};
