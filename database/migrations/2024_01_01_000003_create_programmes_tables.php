<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('level'); // ecd | primary | secondary | extracurricular
            $table->string('icon_emoji', 10)->nullable();
            $table->string('color_class')->default('blue');
            $table->string('age_range', 40)->nullable();
            $table->text('excerpt')->nullable();
            $table->boolean('published')->default(true);
            $table->integer('position')->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('programme_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->unique(['programme_id', 'locale']);
        });

        Schema::create('programme_slugs', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->boolean('active')->default(false);
            $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('programme_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_revisions');
        Schema::dropIfExists('programme_slugs');
        Schema::dropIfExists('programme_translations');
        Schema::dropIfExists('programmes');
    }
};
