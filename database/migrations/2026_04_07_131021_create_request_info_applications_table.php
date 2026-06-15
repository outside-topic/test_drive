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
        Schema::create('request_info_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Course::class)->constrained()->cascadeOnDelete();
            $table->string("name", 255);
            $table->string("email");
            $table->string('contact_no');
            $table->string('country');
            $table->dateTime('user_time');
            $table->string('user_timezone');
            $table->string("designation", 450)->nullable();
            $table->string("organization", 450)->nullable();
            $table->boolean("status")->default(false);
            $table->text("note")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_info_applications');
    }
};