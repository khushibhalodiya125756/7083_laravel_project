<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_code', 30)->unique();
            $table->string('title', 150);
            $table->string('category', 60)->index();
            $table->text('description')->nullable();
            $table->string('location', 255);
            $table->string('city', 100)->index();
            $table->date('event_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->text('required_skills')->nullable();
            $table->unsignedInteger('capacity')->default(20);
            $table->string('status', 30)->default('Upcoming')->index();
            $table->timestamps();
        });

        Schema::create('event_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained('volunteers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('role', 80)->default('General Volunteer');
            $table->string('status', 30)->default('Assigned')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'volunteer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_assignments');
        Schema::dropIfExists('events');
    }
};
