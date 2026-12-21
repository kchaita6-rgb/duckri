<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มระบบ BOM, การจองสต็อก และใบสั่งซื้อ/เบิกอะไหล่ (DRD)
|--------------------------------------------------------------------------
| - ขยาย drd_stock_items (reservedQuantity, reorderQty, defaultSupplier, unitCost)
| - ขยาย drd_projects (bomTargetType, bomTargetId, bomAutoDeduct, bomStatus)
| - สร้างตาราง drd_bom_items, drd_stock_reservations, drd_spare_part_orders
|   และ drd_spare_part_order_items (ใช้ UUID char(36) เป็น Primary Key)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBomAndSparePartOrdersTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('drd_stock_items')) {
            Schema::table('drd_stock_items', function (Blueprint $table) {
                if (!Schema::hasColumn('drd_stock_items', 'reservedQuantity')) {
                    $table->decimal('reservedQuantity', 12, 2)->default(0)->after('quantityOnHand');
                }
                if (!Schema::hasColumn('drd_stock_items', 'reorderQty')) {
                    $table->decimal('reorderQty', 12, 2)->default(0)->after('minimumStock');
                }
                if (!Schema::hasColumn('drd_stock_items', 'defaultSupplier')) {
                    $table->string('defaultSupplier', 191)->nullable()->default('')->after('location');
                }
                if (!Schema::hasColumn('drd_stock_items', 'unitCost')) {
                    $table->decimal('unitCost', 12, 2)->default(0)->after('defaultSupplier');
                }
            });
        }

        if (Schema::hasTable('drd_projects')) {
            Schema::table('drd_projects', function (Blueprint $table) {
                if (!Schema::hasColumn('drd_projects', 'bomTargetType')) {
                    $table->string('bomTargetType', 32)->nullable()->after('sourceRefId');
                }
                if (!Schema::hasColumn('drd_projects', 'bomTargetId')) {
                    $table->unsignedInteger('bomTargetId')->nullable()->after('bomTargetType');
                }
                if (!Schema::hasColumn('drd_projects', 'bomAutoDeduct')) {
                    $table->tinyInteger('bomAutoDeduct')->default(1)->after('bomTargetId');
                }
                if (!Schema::hasColumn('drd_projects', 'bomStatus')) {
                    $table->string('bomStatus', 32)->default('NONE')->after('bomAutoDeduct');
                }
            });
        }

        if (!Schema::hasTable('drd_bom_items')) {
            Schema::create('drd_bom_items', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('targetType', 32); // SOLUTION | PRODUCT
                $table->unsignedInteger('targetId');
                $table->char('stockItemId', 36);
                $table->decimal('qtyPerUnit', 12, 2)->default(1);
                $table->string('note', 255)->nullable()->default('');
                $table->dateTime('createdAt')->useCurrent();
                $table->dateTime('updatedAt')->useCurrent();

                $table->unique(['targetType', 'targetId', 'stockItemId'], 'uk_drd_bom_target_item');
                $table->index('stockItemId', 'idx_drd_bom_stock');
            });
        }

        if (!Schema::hasTable('drd_stock_reservations')) {
            Schema::create('drd_stock_reservations', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->char('projectId', 36);
                $table->char('stockItemId', 36);
                $table->decimal('requiredQty', 12, 2)->default(0);
                $table->decimal('reservedQty', 12, 2)->default(0);
                $table->decimal('issuedQty', 12, 2)->default(0);
                $table->string('status', 32)->default('PENDING'); // PENDING | PARTIAL | RESERVED | ISSUED | CANCELLED
                $table->string('note', 255)->nullable()->default('');
                $table->dateTime('createdAt')->useCurrent();
                $table->dateTime('updatedAt')->useCurrent();

                $table->unique(['projectId', 'stockItemId'], 'uk_drd_res_project_item');
                $table->index('stockItemId', 'idx_drd_res_stock');
            });
        }

        if (!Schema::hasTable('drd_spare_part_orders')) {
            Schema::create('drd_spare_part_orders', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('poNumber', 32)->unique();
                $table->string('orderType', 24)->default('SUPPLIER_PO'); // REQUISITION | SUPPLIER_PO
                $table->string('triggerSource', 32)->default('MANUAL'); // MANUAL | AUTO_LOW_STOCK | BOM_SHORTAGE
                $table->string('supplierName', 191)->nullable()->default('');
                $table->string('supplierContact', 191)->nullable()->default('');
                $table->char('projectId', 36)->nullable();
                $table->string('status', 32)->default('REQUESTED'); // DRAFT | REQUESTED | ORDERED | PARTIAL_RECEIVED | RECEIVED | CANCELLED
                $table->date('expectedDate')->nullable();
                $table->dateTime('receivedAt')->nullable();
                $table->char('requestedByUserId', 36)->nullable()->default('');
                $table->string('requestedByName', 191)->nullable()->default('');
                $table->string('approvedByEmail', 191)->nullable()->default('');
                $table->decimal('totalAmount', 14, 2)->default(0);
                $table->text('note')->nullable();
                $table->dateTime('createdAt')->useCurrent();
                $table->dateTime('updatedAt')->useCurrent();

                $table->index(['status', 'createdAt'], 'idx_drd_spo_status');
            });
        }

        if (!Schema::hasTable('drd_spare_part_order_items')) {
            Schema::create('drd_spare_part_order_items', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->char('sparePartOrderId', 36);
                $table->char('stockItemId', 36);
                $table->decimal('orderedQty', 12, 2)->default(1);
                $table->decimal('receivedQty', 12, 2)->default(0);
                $table->decimal('unitCost', 12, 2)->default(0);
                $table->decimal('lineTotal', 14, 2)->default(0);
                $table->string('note', 255)->nullable()->default('');
                $table->dateTime('createdAt')->useCurrent();
                $table->dateTime('updatedAt')->useCurrent();

                $table->index('sparePartOrderId', 'idx_drd_spoi_order');
                $table->index('stockItemId', 'idx_drd_spoi_stock');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('drd_spare_part_order_items');
        Schema::dropIfExists('drd_spare_part_orders');
        Schema::dropIfExists('drd_stock_reservations');
        Schema::dropIfExists('drd_bom_items');

        if (Schema::hasTable('drd_projects')) {
            Schema::table('drd_projects', function (Blueprint $table) {
                foreach (['bomStatus', 'bomAutoDeduct', 'bomTargetId', 'bomTargetType'] as $col) {
                    if (Schema::hasColumn('drd_projects', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('drd_stock_items')) {
            Schema::table('drd_stock_items', function (Blueprint $table) {
                foreach (['unitCost', 'defaultSupplier', 'reorderQty', 'reservedQuantity'] as $col) {
                    if (Schema::hasColumn('drd_stock_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
