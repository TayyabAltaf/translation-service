<?php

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
        Schema::table('translations', function (Blueprint $table) {
            $table->index(['locale', 'id'], 'translations_locale_id_idx');
            $table->index(['locale', 'key'], 'translations_locale_key_idx');
        });

        Schema::table('translation_tag', function (Blueprint $table) {
            $table->index(['tag_id', 'translation_id'], 'translation_tag_tag_translation_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('translations', function (Blueprint $table) {
            $table->dropIndex('translations_locale_id_idx');
            $table->dropIndex('translations_locale_key_idx');
        });

        Schema::table('translation_tag', function (Blueprint $table) {
            $table->dropIndex('translation_tag_tag_translation_idx');
        });
    }
};
