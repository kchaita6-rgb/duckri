<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มคอลัมน์ sidebar_style ในตาราง product_type
|--------------------------------------------------------------------------
| ใช้เก็บสไตล์ CSS เฉพาะของแต่ละประเภทสินค้าในแถบเมนูซ้ายของหน้า /products
| (เช่น พื้นหลังไล่สีของแบรนด์ SHIROTA)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSidebarStyleToProductTypeTable extends Migration
{
    /**
     * Add nullable sidebar_style column to product_type for custom /products sidebar styling.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('product_type') && !Schema::hasColumn('product_type', 'sidebar_style')) {
            Schema::table('product_type', function (Blueprint $table) {
                $table->text('sidebar_style')->nullable();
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
        if (Schema::hasTable('product_type') && Schema::hasColumn('product_type', 'sidebar_style')) {
            Schema::table('product_type', function (Blueprint $table) {
                $table->dropColumn('sidebar_style');
            });
        }
    }
}
