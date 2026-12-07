<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entries', function (Blueprint $table): void {
            $table->string('title_ru')->nullable()->after('title');
            $table->string('title_en')->nullable()->after('title_ru');
            $table->text('preview_body_ru')->nullable()->after('preview_body');
            $table->text('preview_body_en')->nullable()->after('preview_body_ru');
            $table->longText('body_ru')->nullable()->after('body');
            $table->longText('body_en')->nullable()->after('body_ru');
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->string('name_ru')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_ru');
            $table->text('caption_ru')->nullable()->after('caption');
            $table->text('caption_en')->nullable()->after('caption_ru');
            $table->longText('body_ru')->nullable()->after('body');
            $table->longText('body_en')->nullable()->after('body_ru');
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->string('author_title_ru')->nullable()->after('author_title');
            $table->string('author_title_en')->nullable()->after('author_title_ru');
            $table->text('content_ru')->nullable()->after('content');
            $table->text('content_en')->nullable()->after('content_ru');
        });

        Schema::table('sliders', function (Blueprint $table): void {
            $table->string('title_ru')->nullable()->after('title');
            $table->string('title_en')->nullable()->after('title_ru');
            $table->string('subtitle_ru')->nullable()->after('subtitle');
            $table->string('subtitle_en')->nullable()->after('subtitle_ru');
        });

        Schema::table('content_blocks', function (Blueprint $table): void {
            $table->string('title_ru')->nullable()->after('title');
            $table->string('title_en')->nullable()->after('title_ru');
            $table->longText('content_ru')->nullable()->after('content');
            $table->longText('content_en')->nullable()->after('content_ru');
        });
    }

    public function down(): void
    {
        Schema::table('entries', function (Blueprint $table): void {
            $table->dropColumn(['title_ru', 'title_en', 'preview_body_ru', 'preview_body_en', 'body_ru', 'body_en']);
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn(['name_ru', 'name_en', 'caption_ru', 'caption_en', 'body_ru', 'body_en']);
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropColumn(['author_title_ru', 'author_title_en', 'content_ru', 'content_en']);
        });

        Schema::table('sliders', function (Blueprint $table): void {
            $table->dropColumn(['title_ru', 'title_en', 'subtitle_ru', 'subtitle_en']);
        });

        Schema::table('content_blocks', function (Blueprint $table): void {
            $table->dropColumn(['title_ru', 'title_en', 'content_ru', 'content_en']);
        });
    }
};
