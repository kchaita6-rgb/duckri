<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มระบบ Quotation Builder (Canvas/PDF) และการแจ้งเตือนลูกค้า
|--------------------------------------------------------------------------
| - quatation : เพิ่ม canvas_json, pdf_path, total_amount, sent_at
| - customer_notifications : สร้างตารางเก็บการแจ้งเตือนลูกค้า (เช่น ส่งใบเสนอราคาแล้ว)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuotationCanvasAndNotifications extends Migration
{
    public function up()
    {
        if (Schema::hasTable('quatation')) {
            Schema::table('quatation', function (Blueprint $table) {
                if (!Schema::hasColumn('quatation', 'canvas_json')) {
                    $table->longText('canvas_json')->nullable();
                }
                if (!Schema::hasColumn('quatation', 'pdf_path')) {
                    $table->string('pdf_path', 255)->nullable();
                }
                if (!Schema::hasColumn('quatation', 'total_amount')) {
                    $table->decimal('total_amount', 12, 2)->nullable();
                }
                if (!Schema::hasColumn('quatation', 'sent_at')) {
                    $table->timestamp('sent_at')->nullable();
                }
            });
        }

        if (!Schema::hasTable('customer_notifications')) {
            Schema::create('customer_notifications', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->index();
                $table->string('type', 64)->default('quotation_sent');
                $table->string('title', 255);
                $table->text('message');
                $table->string('link', 255)->nullable();
                $table->string('reference_code', 64)->nullable()->index();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('customer_notifications');

        if (Schema::hasTable('quatation')) {
            Schema::table('quatation', function (Blueprint $table) {
                foreach (['sent_at', 'total_amount', 'pdf_path', 'canvas_json'] as $col) {
                    if (Schema::hasColumn('quatation', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
