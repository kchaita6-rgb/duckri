<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มฟิลด์เชื่อมโยง ERP ให้ตาราง DRD (drd_stock_items, drd_projects)
|--------------------------------------------------------------------------
| - drd_stock_items : เพิ่ม itemGroup, webProductId, webSolutionId เพื่อเชื่อมกับสินค้าหน้าเว็บ
| - drd_projects    : เพิ่ม sourceType, sourceRefId เพื่ออ้างอิงที่มา (เช่นจาก PO หรือ QT)
| หมายเหตุ: เช็ก hasTable ก่อนเสมอ เพราะตาราง drd_* อาจถูกจัดการจากฐานข้อมูลฝั่ง DRD แยกต่างหาก
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddErpFieldsToDrdTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('drd_stock_items')) {
            Schema::table('drd_stock_items', function (Blueprint $table) {
                if (!Schema::hasColumn('drd_stock_items', 'itemGroup')) {
                    $table->string('itemGroup', 32)->default('SPARE_PART')->after('itemCode');
                }
                if (!Schema::hasColumn('drd_stock_items', 'webProductId')) {
                    $table->unsignedInteger('webProductId')->nullable()->after('itemGroup');
                }
                if (!Schema::hasColumn('drd_stock_items', 'webSolutionId')) {
                    $table->unsignedInteger('webSolutionId')->nullable()->after('webProductId');
                }
            });
        }

        if (Schema::hasTable('drd_projects')) {
            Schema::table('drd_projects', function (Blueprint $table) {
                if (!Schema::hasColumn('drd_projects', 'sourceType')) {
                    $table->string('sourceType', 32)->nullable()->after('source');
                }
                if (!Schema::hasColumn('drd_projects', 'sourceRefId')) {
                    $table->unsignedInteger('sourceRefId')->nullable()->after('sourceType');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('drd_stock_items')) {
            Schema::table('drd_stock_items', function (Blueprint $table) {
                foreach (['webSolutionId', 'webProductId', 'itemGroup'] as $col) {
                    if (Schema::hasColumn('drd_stock_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('drd_projects')) {
            Schema::table('drd_projects', function (Blueprint $table) {
                foreach (['sourceRefId', 'sourceType'] as $col) {
                    if (Schema::hasColumn('drd_projects', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
