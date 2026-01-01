<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exhibitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location');
            $table->string('artist_name');
            $table->text('artist_bio')->nullable();
            $table->string('category');
            $table->decimal('ticket_price', 10, 2)->nullable();
            $table->integer('capacity')->nullable();
            $table->integer('registered_participants')->default(0);
            $table->string('status')->default('upcoming');
            $table->string('featured_image')->nullable();
            $table->text('additional_info')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibitions');
    }
};