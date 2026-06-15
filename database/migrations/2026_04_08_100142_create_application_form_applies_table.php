<?php

use App\Models\Course;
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
        Schema::create('application_form_applies', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("email");
            $table->string("country");
            $table->foreignIdFor(Course::class)->constrained()->cascadeOnDelete();
            $table->string("work_experience")->nullable();
            $table->datetime("user_time")->nullable();
            $table->string("user_timezone")->nullable();
            $table->string("whatsapp")->nullable();
            $table->string("designation")->nullable();
            $table->string("organization")->nullable();
            $table->string("education", 500);
            $table->boolean("status")->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_form_applies');
    }
};