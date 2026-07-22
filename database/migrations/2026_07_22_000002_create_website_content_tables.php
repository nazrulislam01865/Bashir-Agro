<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('group_name')->default('General');
            $table->longText('value')->nullable();
            $table->string('input_type')->default('text');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('navigation_items', function (Blueprint $table): void {
            $table->id();
            $table->string('label', 50);
            $table->string('section_key', 50)->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('hero_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table): void {
            $table->id();
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('statistics', function (Blueprint $table): void {
            $table->id();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('value')->default(0);
            $table->string('suffix', 10)->nullable();
            $table->string('label');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('about_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description_primary')->nullable();
            $table->text('description_secondary')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('badge_title')->nullable();
            $table->text('badge_text')->nullable();
            $table->timestamps();
        });

        Schema::create('about_points', function (Blueprint $table): void {
            $table->id();
            $table->text('text');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('focus_areas', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('tagline')->nullable();
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('direction_cards', function (Blueprint $table): void {
            $table->id();
            $table->string('image_path')->nullable();
            $table->string('number', 10);
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('owner_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('quote')->nullable();
            $table->text('description')->nullable();
            $table->string('owner_name');
            $table->string('owner_designation')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table): void {
            $table->id();
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->string('phone_primary')->nullable();
            $table->string('phone_secondary')->nullable();
            $table->string('email')->nullable();
            $table->string('business_hours')->nullable();
            $table->string('address_icon_path')->nullable();
            $table->string('phone_icon_path')->nullable();
            $table->string('email_icon_path')->nullable();
            $table->string('hours_icon_path')->nullable();
            $table->text('map_embed_url')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('cta_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cta_sections');
        Schema::dropIfExists('contact_sections');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('owner_messages');
        Schema::dropIfExists('direction_cards');
        Schema::dropIfExists('focus_areas');
        Schema::dropIfExists('about_points');
        Schema::dropIfExists('about_sections');
        Schema::dropIfExists('statistics');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('hero_sections');
        Schema::dropIfExists('navigation_items');
        Schema::dropIfExists('site_settings');
    }
};
