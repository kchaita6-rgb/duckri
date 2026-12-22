<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มฟิลด์จากระบบ Excel Schedule Plan ให้ drd_projects และ drd_customers
|--------------------------------------------------------------------------
| - drd_projects  : jobCode, jobCategory (PROJECT|MACHINE_PART|TRADING), poNumber, poDate,
|                   actualDeliveryDate, foremanUserId, foremanName, excelStatusNote
| - drd_customers : shortCode, aliasesJson, taxId, address, placeDelivery, fax, labelTemplate
| หมายเหตุ: รองรับทั้ง MySQL และ SQLite และเช็ก hasTable/hasColumn ทุกครั้ง (PHP 7.4 compatible)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSchedulePlanFieldsToDrdTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('drd_projects')) {
            Schema::table('drd_projects', function (Blueprint $table) {
                if (!Schema::hasColumn('drd_projects', 'jobCode')) {
                    $table->string('jobCode', 32)->nullable()->unique();
                }
                if (!Schema::hasColumn('drd_projects', 'jobCategory')) {
                    $table->string('jobCategory', 20)->default('PROJECT');
                }
                if (!Schema::hasColumn('drd_projects', 'poNumber')) {
                    $table->string('poNumber', 100)->default('');
                }
                if (!Schema::hasColumn('drd_projects', 'poDate')) {
                    $table->date('poDate')->nullable();
                }
                if (!Schema::hasColumn('drd_projects', 'actualDeliveryDate')) {
                    $table->date('actualDeliveryDate')->nullable();
                }
                if (!Schema::hasColumn('drd_projects', 'foremanUserId')) {
                    $table->string('foremanUserId', 36)->nullable()->default('');
                }
                if (!Schema::hasColumn('drd_projects', 'foremanName')) {
                    $table->string('foremanName', 120)->default('');
                }
                if (!Schema::hasColumn('drd_projects', 'excelStatusNote')) {
                    $table->string('excelStatusNote', 60)->default('');
                }
            });
        }

        if (Schema::hasTable('drd_customers')) {
            Schema::table('drd_customers', function (Blueprint $table) {
                if (!Schema::hasColumn('drd_customers', 'shortCode')) {
                    $table->string('shortCode', 40)->default('');
                }
                if (!Schema::hasColumn('drd_customers', 'aliasesJson')) {
                    $table->text('aliasesJson')->nullable();
                }
                if (!Schema::hasColumn('drd_customers', 'taxId')) {
                    $table->string('taxId', 32)->default('');
                }
                if (!Schema::hasColumn('drd_customers', 'address')) {
                    $table->text('address')->nullable();
                }
                if (!Schema::hasColumn('drd_customers', 'placeDelivery')) {
                    $table->string('placeDelivery', 255)->default('');
                }
                if (!Schema::hasColumn('drd_customers', 'fax')) {
                    $table->string('fax', 50)->default('');
                }
                if (!Schema::hasColumn('drd_customers', 'labelTemplate')) {
                    $table->string('labelTemplate', 40)->default('STANDARD');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('drd_projects')) {
            Schema::table('drd_projects', function (Blueprint $table) {
                $cols = [
                    'excelStatusNote',
                    'foremanName',
                    'foremanUserId',
                    'actualDeliveryDate',
                    'poDate',
                    'poNumber',
                    'jobCategory',
                    'jobCode',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('drd_projects', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('drd_customers')) {
            Schema::table('drd_customers', function (Blueprint $table) {
                $cols = [
                    'labelTemplate',
                    'fax',
                    'placeDelivery',
                    'address',
                    'taxId',
                    'aliasesJson',
                    'shortCode',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('drd_customers', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
