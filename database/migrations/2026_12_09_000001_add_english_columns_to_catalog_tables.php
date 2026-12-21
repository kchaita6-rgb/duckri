<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มคอลัมน์ภาษาอังกฤษ (*_en) ให้ตารางแคตตาล็อกและเนื้อหา
|--------------------------------------------------------------------------
| รองรับระบบสลับภาษาหน้าบ้าน (th/en) บนตาราง product, solution, blog,
| product_type, product_category, product_brand และ link_program
| หมายเหตุ: หากจะรันไฟล์ db/add_english_catalog_translations.sql หรือ
| EnglishCatalogTranslationSeeder ต้องรัน migration นี้ให้ผ่านก่อนเสมอ
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnglishColumnsToCatalogTables extends Migration
{
    /**
     * Add nullable *_en columns to frontend catalog and content tables.
     * Safe for both existing MySQL databases and fresh SQLite test runs.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('product')) {
            Schema::table('product', function (Blueprint $table) {
                if (!Schema::hasColumn('product', 'name_en')) {
                    $table->string('name_en', 256)->nullable();
                }
                if (!Schema::hasColumn('product', 'about_en')) {
                    $table->string('about_en', 256)->nullable();
                }
                if (!Schema::hasColumn('product', 'description_en')) {
                    $table->text('description_en')->nullable();
                }
            });
        }

        if (Schema::hasTable('solution')) {
            Schema::table('solution', function (Blueprint $table) {
                if (!Schema::hasColumn('solution', 'name_en')) {
                    $table->string('name_en', 256)->nullable();
                }
                if (!Schema::hasColumn('solution', 'about_en')) {
                    $table->string('about_en', 1024)->nullable();
                }
                if (!Schema::hasColumn('solution', 'description_en')) {
                    $table->text('description_en')->nullable();
                }
            });
        }

        if (Schema::hasTable('blog')) {
            Schema::table('blog', function (Blueprint $table) {
                if (!Schema::hasColumn('blog', 'title_en')) {
                    $table->string('title_en', 256)->nullable();
                }
                if (!Schema::hasColumn('blog', 'description_en')) {
                    $table->string('description_en', 1024)->nullable();
                }
                if (!Schema::hasColumn('blog', 'content_en')) {
                    $table->text('content_en')->nullable();
                }
            });
        }

        if (Schema::hasTable('product_type')) {
            Schema::table('product_type', function (Blueprint $table) {
                if (!Schema::hasColumn('product_type', 'name_en')) {
                    $table->string('name_en', 64)->nullable();
                }
            });
        }

        if (Schema::hasTable('product_category')) {
            Schema::table('product_category', function (Blueprint $table) {
                if (!Schema::hasColumn('product_category', 'name_en')) {
                    $table->string('name_en', 64)->nullable();
                }
            });
        }

        if (Schema::hasTable('product_brand')) {
            Schema::table('product_brand', function (Blueprint $table) {
                if (!Schema::hasColumn('product_brand', 'name_en')) {
                    $table->string('name_en', 64)->nullable();
                }
            });
        }

        if (Schema::hasTable('link_program')) {
            Schema::table('link_program', function (Blueprint $table) {
                if (!Schema::hasColumn('link_program', 'program_name_en')) {
                    $table->string('program_name_en', 256)->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $drops = [
            'product' => ['name_en', 'about_en', 'description_en'],
            'solution' => ['name_en', 'about_en', 'description_en'],
            'blog' => ['title_en', 'description_en', 'content_en'],
            'product_type' => ['name_en'],
            'product_category' => ['name_en'],
            'product_brand' => ['name_en'],
            'link_program' => ['program_name_en'],
        ];

        foreach ($drops as $tableName => $columns) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
                foreach ($columns as $col) {
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
