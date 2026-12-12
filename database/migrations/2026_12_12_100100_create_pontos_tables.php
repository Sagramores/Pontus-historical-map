<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->foreignId('parent_id')->nullable()->constrained('regions')->nullOnDelete();
            $t->json('name');
            $t->decimal('lat', 9, 6)->nullable();
            $t->decimal('lng', 9, 6)->nullable();
            $t->string('wikidata_id', 20)->nullable();
            $t->timestamps();
        });

        Schema::create('licenses', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->json('name');
            $t->string('url')->nullable();
            $t->boolean('is_open')->default(true);
            $t->timestamps();
        });

        Schema::create('sources', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 20)->default('book'); // book|interview|archive|web|other
            $t->string('title');
            $t->string('author')->nullable();
            $t->string('publisher')->nullable();
            $t->string('year', 10)->nullable();
            $t->string('url')->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('records', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('type', 20);
            $t->string('subtype', 30)->nullable();
            $t->string('slug')->index();
            $t->json('title');
            $t->json('summary')->nullable();
            $t->json('description')->nullable();
            $t->json('details')->nullable();
            $t->string('status', 20)->default('draft');
            $t->foreignId('license_id')->constrained('licenses');
            $t->foreignId('source_id')->constrained('sources');
            $t->string('locator')->nullable();      // σελίδα, λεπτό, αρ. φακέλου
            $t->foreignId('researcher_id')->constrained('users');
            $t->string('credit');                   // ερευνητής/συγγραφέας όπως εμφανίζεται
            $t->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $t->string('place_name')->nullable();
            $t->decimal('lat', 9, 6)->nullable();
            $t->decimal('lng', 9, 6)->nullable();
            $t->smallInteger('era_from')->nullable();
            $t->smallInteger('era_to')->nullable();
            $t->string('era_label')->nullable();
            $t->string('wikidata_id', 20)->nullable();
            $t->timestamp('consent_at')->nullable();
            $t->string('consent_version', 30)->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamp('withdrawn_at')->nullable();
            $t->timestamps();
            $t->softDeletes();

            $t->index(['status', 'type']);
            $t->index(['lat', 'lng']);
        });

        Schema::create('record_revisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('record_id')->constrained('records')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action', 30);
            $t->json('snapshot');
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('record_revisions');
        Schema::dropIfExists('records');
        Schema::dropIfExists('sources');
        Schema::dropIfExists('licenses');
        Schema::dropIfExists('regions');
    }
};
