<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint events) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('general');
            $table->string('excerpt', 400)->nullable();
            $table->date('published_at')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('published')->default(false);
            $table->integer('position')->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('events_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('events_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('title');
            $table->string('excerpt', 400)->nullable();
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->unique(['events_id', 'locale']);
        });

        Schema::create('events_slugs', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->boolean('active')->default(false);
            $table->foreignId('events_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('events_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('events_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('twill_users')->nullOnDelete();
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events_revisions');
        Schema::dropIfExists('events_slugs');
        Schema::dropIfExists('events_translations');
        Schema::dropIfExists('events');
    }
};
