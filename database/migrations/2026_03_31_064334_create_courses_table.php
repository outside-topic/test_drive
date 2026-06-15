<?php

use App\Models\Category;
use App\Models\CourseMode;
use App\Models\University;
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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string("name", 400);
            $table->string('slug', 450);
            $table->string("short_description", 500)->nullable();
            $table->text("introduction")->nullable();
            $table->string("level")->nullable();
            $table->string("duration")->nullable();
            $table->string("intake")->nullable();
            $table->string("awarded_by", 255)->nullable();
            $table->string("language")->default("English");
            $table->foreignIdFor(Category::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(CourseMode::class)->constrained()->cascadeOnDelete();
            $table->integer("total_assignment")->nullable();
            $table->integer("unite_per_module")->nullable();
            $table->integer("credits")->nullable();
            $table->integer("capacity")->nullable();
            $table->integer("total_unit")->nullable();
            $table->integer("total_ect")->nullable();
            $table->foreignIdFor(University::class)->constrained()->cascadeOnDelete();
            $table->string("action_research_paper")->nullable();
            $table->integer("arp_ect")->nullable();
            $table->string("assign_details")->nullable();
            $table->integer("program_fee")->default(0);
            $table->string("timezone")->nullable()->default("UTC+6");
            $table->integer("special_fee")->nullable()->default(0);
            $table->string("currency")->default("GBP");
            $table->date("start_date")->nullable();
            $table->date("end_date")->nullable();
            $table->date("enroll_close")->nullable();
            $table->string("image", 500)->nullable();
            $table->string("scholarship")->nullable()->default('unavailable');
            $table->string("featured")->default(false);
            $table->boolean("status")->default(false);
            $table->timestamps();
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
