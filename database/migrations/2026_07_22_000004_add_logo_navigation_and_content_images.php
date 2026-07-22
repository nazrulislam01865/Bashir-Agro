<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('statistics') && ! Schema::hasColumn('statistics', 'image_path')) {
            Schema::table('statistics', function (Blueprint $table): void {
                $table->string('image_path')->nullable()->after('icon');
            });
        }

        if (Schema::hasTable('direction_cards') && ! Schema::hasColumn('direction_cards', 'image_path')) {
            Schema::table('direction_cards', function (Blueprint $table): void {
                $table->string('image_path')->nullable()->after('icon');
            });
        }

        if (Schema::hasTable('contact_sections')) {
            foreach (['address_icon_path', 'phone_icon_path', 'email_icon_path', 'hours_icon_path'] as $column) {
                if (! Schema::hasColumn('contact_sections', $column)) {
                    Schema::table('contact_sections', function (Blueprint $table) use ($column): void {
                        $table->string($column)->nullable();
                    });
                }
            }
        }

        if (! Schema::hasTable('navigation_items')) {
            Schema::create('navigation_items', function (Blueprint $table): void {
                $table->id();
                $table->string('label', 50);
                $table->string('section_key', 50)->unique();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('navigation_items') && ! Schema::hasColumn('navigation_items', 'sort_order')) {
            Schema::table('navigation_items', function (Blueprint $table): void {
                $table->unsignedInteger('sort_order')->default(0);
            });
        }

        if (Schema::hasTable('site_settings')) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => 'logo_path'],
                [
                    'label' => 'Website logo',
                    'group_name' => 'General',
                    'value' => 'public:images/default/bashir-agro-logo.svg',
                    'input_type' => 'image',
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            DB::table('site_settings')->updateOrInsert(
                ['key' => 'logo_alt'],
                [
                    'label' => 'Logo alt text',
                    'group_name' => 'General',
                    'value' => 'Bashir Agro logo',
                    'input_type' => 'text',
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $navigation = [
            ['label' => 'About', 'section_key' => 'about', 'sort_order' => 1],
            ['label' => 'Focus Areas', 'section_key' => 'focus', 'sort_order' => 2],
            ['label' => 'Mission', 'section_key' => 'mission', 'sort_order' => 3],
            ['label' => 'Gallery', 'section_key' => 'gallery', 'sort_order' => 4],
            ['label' => "Owner's Message", 'section_key' => 'message', 'sort_order' => 5],
            ['label' => 'Contact', 'section_key' => 'contact', 'sort_order' => 6],
        ];

        foreach ($navigation as $item) {
            DB::table('navigation_items')->updateOrInsert(
                ['section_key' => $item['section_key']],
                [...$item, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        if (Schema::hasTable('contact_sections')) {
            $contact = DB::table('contact_sections')->orderBy('id')->first();
            if ($contact) {
                DB::table('contact_sections')->where('id', $contact->id)->update([
                    'address_icon_path' => $contact->address_icon_path ?: 'public:images/default/contact-location.svg',
                    'phone_icon_path' => $contact->phone_icon_path ?: 'public:images/default/contact-phone.svg',
                    'email_icon_path' => $contact->email_icon_path ?: 'public:images/default/contact-email.svg',
                    'hours_icon_path' => $contact->hours_icon_path ?: 'public:images/default/contact-hours.svg',
                ]);
            }
        }

        if (Schema::hasTable('statistics')) {
            $images = [
                'public:images/default/stat-farm.svg',
                'public:images/default/stat-fish.svg',
                'public:images/default/stat-community.svg',
                'public:images/default/stat-vision.svg',
            ];
            foreach (DB::table('statistics')->orderBy('id')->get() as $index => $item) {
                if (blank($item->image_path ?? null)) {
                    DB::table('statistics')->where('id', $item->id)->update(['image_path' => $images[$index % count($images)]]);
                }
            }
        }

        if (Schema::hasTable('direction_cards')) {
            $images = [
                'public:images/default/direction-mission.svg',
                'public:images/default/direction-vision.svg',
                'public:images/default/direction-values.svg',
            ];
            foreach (DB::table('direction_cards')->orderBy('id')->get() as $index => $item) {
                if (blank($item->image_path ?? null)) {
                    DB::table('direction_cards')->where('id', $item->id)->update(['image_path' => $images[$index % count($images)]]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_items');

        if (Schema::hasTable('statistics') && Schema::hasColumn('statistics', 'image_path')) {
            Schema::table('statistics', fn (Blueprint $table) => $table->dropColumn('image_path'));
        }

        if (Schema::hasTable('direction_cards') && Schema::hasColumn('direction_cards', 'image_path')) {
            Schema::table('direction_cards', fn (Blueprint $table) => $table->dropColumn('image_path'));
        }

        if (Schema::hasTable('contact_sections')) {
            $columns = array_values(array_filter(
                ['address_icon_path', 'phone_icon_path', 'email_icon_path', 'hours_icon_path'],
                fn (string $column): bool => Schema::hasColumn('contact_sections', $column)
            ));

            if ($columns !== []) {
                Schema::table('contact_sections', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }
    }
};
