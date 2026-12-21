<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มเลขพัสดุ เลขที่ใบเสนอราคา และหมายเหตุแอดมิน
|--------------------------------------------------------------------------
| - purchase_order : เพิ่ม tracking_number และ admin_note
| - quatation      : เพิ่ม quote_number และ admin_note
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTrackingAndReferenceFields extends Migration
{
    public function up()
    {
        if (Schema::hasTable('purchase_order')) {
            Schema::table('purchase_order', function (Blueprint $table) {
                if (!Schema::hasColumn('purchase_order', 'tracking_number')) {
                    $table->string('tracking_number', 100)->nullable()->default('')->after('status');
                }
                if (!Schema::hasColumn('purchase_order', 'admin_note')) {
                    $table->text('admin_note')->nullable()->after('tracking_number');
                }
            });
        }

        if (Schema::hasTable('quatation')) {
            Schema::table('quatation', function (Blueprint $table) {
                if (!Schema::hasColumn('quatation', 'quote_number')) {
                    $table->string('quote_number', 32)->nullable()->default('')->after('user_id');
                }
                if (!Schema::hasColumn('quatation', 'admin_note')) {
                    $table->text('admin_note')->nullable()->after('status');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('purchase_order')) {
            Schema::table('purchase_order', function (Blueprint $table) {
                foreach (['admin_note', 'tracking_number'] as $col) {
                    if (Schema::hasColumn('purchase_order', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('quatation')) {
            Schema::table('quatation', function (Blueprint $table) {
                foreach (['admin_note', 'quote_number'] as $col) {
                    if (Schema::hasColumn('quatation', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
