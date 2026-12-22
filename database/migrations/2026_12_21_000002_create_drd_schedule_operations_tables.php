<?php

/*
|--------------------------------------------------------------------------
| Migration: สร้างตารางปฏิบัติการสำหรับทดแทนระบบ Excel Schedule Plan ทั้ง 20 ชีต
|--------------------------------------------------------------------------
| - drd_code_sequences       : ตัวคุมเลขรหัสอัตโนมัติ (P/M/T/Serial/DO/SR) รีเซ็ตทุกเดือน
| - drd_company_holidays     : วันหยุดบริษัท/นักขัตฤกษ์สำหรับไฮไลต์สีแดงบน Gantt
| - drd_machine_serials      : ทะเบียน Serial Number เครื่องจักร (ชีต Serial Number MC.)
| - drd_suppliers            : ทะเบียนซับฯ/ร้านค้า เครดิตและเงินสด (ชีต ร้านที่ยังไม่ได้เครดิต)
| - drd_delivery_orders      : หัวใบส่งของ (DO) A4 (ชีต ใบส่งของ SANKO-THACOM)
| - drd_delivery_order_items : รายการสินค้าในใบส่งของ
| - drd_service_reports      : รายงานบริการภาคสนาม A4 (ชีต Service report)
| - drd_service_report_logs  : ตารางเวลาทำงานรายวันของ Service Report
| - drd_address_labels       : ฉลากที่อยู่ DRD / ผู้ส่ง / ผู้รับ 80x50 mm
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDrdScheduleOperationsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('drd_code_sequences')) {
            Schema::create('drd_code_sequences', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('seqKey', 40)->unique();
                $table->unsignedInteger('lastNumber')->default(0);
                $table->dateTime('updatedAt')->nullable();
            });
        }

        if (!Schema::hasTable('drd_company_holidays')) {
            Schema::create('drd_company_holidays', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->date('holidayDate')->unique();
                $table->string('title', 191);
                $table->tinyInteger('isActive')->default(1);
                $table->dateTime('createdAt')->nullable();
            });
        }

        if (!Schema::hasTable('drd_machine_serials')) {
            Schema::create('drd_machine_serials', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('serialNo', 32)->unique();
                $table->string('machineName', 255)->default('');
                $table->string('machineCode', 100)->default('');
                $table->char('projectId', 36)->nullable();
                $table->char('customerId', 36)->nullable();
                $table->string('customerName', 191)->default('');
                $table->string('poNumber', 100)->default('');
                $table->date('poDate')->nullable();
                $table->string('deliveryLabel', 60)->default('');
                $table->string('status', 32)->default('RESERVED');
                $table->text('note')->nullable();
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }

        if (!Schema::hasTable('drd_suppliers')) {
            Schema::create('drd_suppliers', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('name', 191);
                $table->string('specialty', 255)->default('');
                $table->string('creditStatus', 24)->default('CASH_NO_CREDIT');
                $table->unsignedInteger('creditDays')->default(0);
                $table->string('contactName', 191)->default('');
                $table->string('phone', 50)->default('');
                $table->text('address')->nullable();
                $table->string('taxId', 32)->default('');
                $table->text('note')->nullable();
                $table->tinyInteger('isActive')->default(1);
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }

        if (!Schema::hasTable('drd_delivery_orders')) {
            Schema::create('drd_delivery_orders', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('doNumber', 32)->unique();
                $table->date('issueDate')->nullable();
                $table->char('projectId', 36)->nullable();
                $table->char('customerId', 36)->nullable();
                $table->string('customerName', 255)->default('');
                $table->text('customerAddress')->nullable();
                $table->string('customerTel', 60)->default('');
                $table->string('customerFax', 60)->default('');
                $table->string('placeDelivery', 255)->default('');
                $table->string('refPo', 100)->default('');
                $table->string('copyMode', 20)->default('ORIGINAL');
                $table->string('status', 24)->default('DRAFT');
                $table->text('note')->nullable();
                $table->string('createdByEmail', 191)->default('');
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }

        if (!Schema::hasTable('drd_delivery_order_items')) {
            Schema::create('drd_delivery_order_items', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->char('deliveryOrderId', 36);
                $table->unsignedInteger('itemOrder')->default(1);
                $table->text('description');
                $table->decimal('qty', 12, 2)->default(1);
                $table->string('unit', 40)->default('PCS');
                $table->string('remark', 255)->default('');
                $table->index('deliveryOrderId', 'idx_drd_doi_order');
            });
        }

        if (!Schema::hasTable('drd_service_reports')) {
            Schema::create('drd_service_reports', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('reportNo', 32)->unique();
                $table->char('projectId', 36)->nullable();
                $table->char('machineSerialId', 36)->nullable();
                $table->string('customerName', 255)->default('');
                $table->string('requestedBy', 191)->default('');
                $table->text('address')->nullable();
                $table->string('telephone', 60)->default('');
                $table->string('machineType', 191)->default('');
                $table->string('machineNo', 100)->default('');
                $table->text('machineDetail')->nullable();
                $table->text('purposesJson')->nullable();
                $table->string('partFeeType', 20)->default('NONE');
                $table->string('serviceFeeType', 20)->default('NONE');
                $table->text('partsUsedJson')->nullable();
                $table->string('serviceEngineerName', 191)->default('');
                $table->string('acceptedByName', 191)->default('');
                $table->string('status', 24)->default('DRAFT');
                $table->string('createdByEmail', 191)->default('');
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }

        if (!Schema::hasTable('drd_service_report_logs')) {
            Schema::create('drd_service_report_logs', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->char('serviceReportId', 36);
                $table->date('workDate')->nullable();
                $table->string('startTime', 10)->default('');
                $table->string('finishTime', 10)->default('');
                $table->string('workingTimeLabel', 60)->default('');
                $table->text('description')->nullable();
                $table->tinyInteger('isComplete')->default(0);
                $table->unsignedInteger('sortOrder')->default(1);
                $table->index('serviceReportId', 'idx_drd_srl_report');
            });
        }

        if (!Schema::hasTable('drd_address_labels')) {
            Schema::create('drd_address_labels', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('labelType', 24)->default('RECIPIENT');
                $table->string('title', 191)->default('');
                $table->string('name', 255);
                $table->string('phone', 60)->default('');
                $table->text('addressLines')->nullable();
                $table->string('taxId', 32)->default('');
                $table->tinyInteger('isDefault')->default(0);
                $table->dateTime('createdAt')->nullable();
                $table->dateTime('updatedAt')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('drd_address_labels');
        Schema::dropIfExists('drd_service_report_logs');
        Schema::dropIfExists('drd_service_reports');
        Schema::dropIfExists('drd_delivery_order_items');
        Schema::dropIfExists('drd_delivery_orders');
        Schema::dropIfExists('drd_suppliers');
        Schema::dropIfExists('drd_machine_serials');
        Schema::dropIfExists('drd_company_holidays');
        Schema::dropIfExists('drd_code_sequences');
    }
}
