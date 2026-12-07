<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table): void {
            $table->string('author_name_ru')->nullable()->after('author_name');
            $table->string('author_name_en')->nullable()->after('author_name_ru');
            $table->text('source_caption_ru')->nullable()->after('source_caption');
            $table->text('source_caption_en')->nullable()->after('source_caption_ru');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropColumn([
                'author_name_ru', 'author_name_en',
                'source_caption_ru', 'source_caption_en',
            ]);
        });
    }
};
