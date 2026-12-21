
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('professional_title')->nullable();
            $table->string('tagline')->nullable();
            $table->text('introduction')->nullable();
            $table->text('biography')->nullable();
            $table->text('hobbies')->nullable();
            $table->text('goals')->nullable();
            $table->string('email')->nullable();
            $table->string('location')->nullable();
            $table->string('profile_image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_profiles');
    }
};
