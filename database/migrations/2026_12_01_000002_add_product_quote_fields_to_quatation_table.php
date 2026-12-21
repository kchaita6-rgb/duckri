<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มคอลัมน์รองรับการขอใบเสนอราคาสินค้าในตาราง quatation
|--------------------------------------------------------------------------
| เพิ่ม phone, company, quote_type (solution/product) และ items_json
| หมายเหตุ: ชื่อตารางใช้ `quatation` ตามฐานข้อมูลเดิมของระบบ (อย่าแก้ชื่อตาราง)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductQuoteFieldsToQuatationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quatation', function (Blueprint $table) {
            if (!Schema::hasColumn('quatation', 'phone')) {
                $table->string('phone', 64)->nullable()->after('email');
            }
            if (!Schema::hasColumn('quatation', 'company')) {
                $table->string('company', 255)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('quatation', 'quote_type')) {
                $table->string('quote_type', 32)->default('solution')->after('solution_id');
            }
            if (!Schema::hasColumn('quatation', 'items_json')) {
                $table->longText('items_json')->nullable()->after('detail');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quatation', function (Blueprint $table) {
            $cols = [];
            foreach (['phone', 'company', 'quote_type', 'items_json'] as $col) {
                if (Schema::hasColumn('quatation', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
}
