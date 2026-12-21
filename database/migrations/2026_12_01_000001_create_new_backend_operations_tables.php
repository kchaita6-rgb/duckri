<?php

/*
|--------------------------------------------------------------------------
| Migration: สร้างตารางปฏิบัติการหลังบ้านชุดใหม่
|--------------------------------------------------------------------------
| เพิ่ม 3 ตารางหลักสำหรับงานผลิต/คลัง/ตารางเครื่องจักร:
| - production_queues : คิวการผลิต (สถานะ queued -> in_progress -> qc -> completed)
| - inventory_stocks  : สต็อกสินค้าและจุดสั่งซื้อขั้นต่ำ (min_qty)
| - machine_schedules : ตารางเดินเครื่อง ซ่อมบำรุง และสอบเทียบเครื่องจักร
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewBackendOperationsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('production_queues')) {
            Schema::create('production_queues', function (Blueprint $table) {
                $table->id();
                $table->string('queue_code', 32)->unique();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->string('title', 255);
                $table->string('customer_name', 150)->nullable();
                $table->integer('qty')->default(1);
                $table->integer('completed_qty')->default(0);
                // queued, in_progress, qc, completed, delayed
                $table->string('status', 32)->default('queued');
                // normal, high, urgent
                $table->string('priority', 24)->default('normal');
                $table->string('machine_name', 150)->nullable();
                $table->string('assigned_to', 120)->nullable();
                $table->date('start_date')->nullable();
                $table->date('due_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('inventory_stocks')) {
            Schema::create('inventory_stocks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('sku', 64)->unique();
                $table->string('item_name', 255);
                $table->string('category_name', 120)->nullable();
                $table->integer('current_qty')->default(0);
                $table->integer('min_qty')->default(10);
                $table->string('unit', 32)->default('ชิ้น');
                $table->string('location', 120)->default('คลังหลัก A1');
                $table->timestamp('last_restocked_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('machine_schedules')) {
            Schema::create('machine_schedules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('solution_id')->nullable();
                $table->string('machine_code', 40);
                $table->string('machine_name', 200);
                $table->string('task_title', 255);
                // production, maintenance, calibration, standby
                $table->string('task_type', 32)->default('production');
                // scheduled, running, maintenance, completed, paused
                $table->string('status', 32)->default('scheduled');
                $table->string('operator_name', 120)->nullable();
                $table->dateTime('scheduled_start')->nullable();
                $table->dateTime('scheduled_end')->nullable();
                $table->integer('utilization_pct')->default(80);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('machine_schedules');
        Schema::dropIfExists('inventory_stocks');
        Schema::dropIfExists('production_queues');
    }
}
