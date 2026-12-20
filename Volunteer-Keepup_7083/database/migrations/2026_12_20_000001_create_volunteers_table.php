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
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('volunteer_code', 30)->unique();
            $table->string('full_name', 120);
            $table->string('email', 150)->unique();
            $table->string('phone', 30);
            $table->string('gender', 30)->index();
            $table->date('date_of_birth');
            $table->string('address', 255);
            $table->string('city', 100)->index();
            $table->string('state', 100);
            $table->string('postal_code', 20);
            $table->text('skills');
            $table->string('availability', 50)->index();
            $table->date('joining_date')->index();
            $table->string('status', 30)->default('Active')->index();
            $table->string('profile_photo')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
