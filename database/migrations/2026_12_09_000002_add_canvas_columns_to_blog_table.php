<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มคอลัมน์ Blog Canvas Builder และขยาย content เป็น LONGTEXT
|--------------------------------------------------------------------------
| เพิ่ม enable_en, canvas_json และ canvas_json_en ในตาราง blog
| และขยาย content / content_en เป็น LONGTEXT เฉพาะ MySQL เพื่อรองรับบทความยาว/HTML ละเอียด
| ข้อควรระวัง: บน SQLite จะข้ามคำสั่ง ALTER TABLE MODIFY เพื่อไม่ให้ syntax error
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCanvasColumnsToBlogTable extends Migration
{
    /**
     * Add bilingual flag and editable Canvas JSON columns to the blog table,
     * and widen content/content_en to LONGTEXT on MySQL so rich layouts never truncate.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('blog')) {
            return;
        }

        Schema::table('blog', function (Blueprint $table) {
            if (!Schema::hasColumn('blog', 'enable_en')) {
                $table->boolean('enable_en')->default(false);
            }
            if (!Schema::hasColumn('blog', 'canvas_json')) {
                $table->longText('canvas_json')->nullable();
            }
            if (!Schema::hasColumn('blog', 'canvas_json_en')) {
                $table->longText('canvas_json_en')->nullable();
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `blog` MODIFY `content` LONGTEXT NULL');
            if (Schema::hasColumn('blog', 'content_en')) {
                DB::statement('ALTER TABLE `blog` MODIFY `content_en` LONGTEXT NULL');
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('blog')) {
            return;
        }

        Schema::table('blog', function (Blueprint $table) {
            foreach (['enable_en', 'canvas_json', 'canvas_json_en'] as $col) {
                if (Schema::hasColumn('blog', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
