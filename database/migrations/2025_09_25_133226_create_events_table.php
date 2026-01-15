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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['kajian', 'pengajian', 'nikah', 'aqiqah', 'tahlil', 'event_khusus', 'tpa', 'tahfidz']);
            $table->datetime('start_datetime');
            $table->datetime('end_datetime')->nullable();
            $table->string('location')->nullable();
            $table->string('speaker')->nullable();
            $table->integer('capacity')->nullable();
            $table->integer('registered_count')->default(0);
            $table->decimal('fee', 10, 2)->nullable();
            $table->boolean('is_free')->default(true);
            $table->boolean('requires_registration')->default(false);
            $table->enum('status', ['draft', 'published', 'ongoing', 'completed', 'cancelled'])->default('draft');
            $table->string('image_path')->nullable();
            $table->json('contact_info')->nullable();
            $table->text('requirements')->nullable();
            $table->timestamps();

            $table->index(['type', 'start_datetime']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
