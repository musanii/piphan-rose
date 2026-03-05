<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Staff Members
        Schema::create('staff_members', function (Blueprint $table) {
            $table->id();
            $table->string('title');         // display name
            $table->string('slug')->unique();
            $table->string('role');
            $table->string('department')->nullable();
            $table->string('qualification', 200)->nullable();
            $table->text('bio')->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_leadership')->default(false);
            $table->boolean('published')->default(true);
            $table->integer('position')->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('staff_member_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
            $table->json('payload');
            $table->timestamps();
        });

        // Testimonials
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('title');         // author name
            $table->string('role');
            $table->text('quote');
            $table->tinyInteger('stars')->default(5);
            $table->string('initials', 5)->nullable();
            $table->string('avatar_color')->default('royal');
            $table->boolean('published')->default(true);
            $table->integer('position')->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('testimonial_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('testimonial_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonial_revisions');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('staff_member_revisions');
        Schema::dropIfExists('staff_members');
    }
};
