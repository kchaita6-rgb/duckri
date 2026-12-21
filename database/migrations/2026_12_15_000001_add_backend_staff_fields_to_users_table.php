<?php

/*
|--------------------------------------------------------------------------
| Migration: เพิ่มข้อมูลสิทธิ์และตำแหน่งพนักงานหลังบ้านในตาราง users
|--------------------------------------------------------------------------
| เพิ่ม backend_role (index), position และ department_name
| ใช้ร่วมกับระบบจัดการทีมงาน (/backend/staff) และ middleware backend.access:*
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBackendStaffFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'backend_role')) {
                $table->string('backend_role', 50)->nullable()->index();
            }
            if (!Schema::hasColumn('users', 'position')) {
                $table->string('position', 150)->nullable()->default('');
            }
            if (!Schema::hasColumn('users', 'department_name')) {
                $table->string('department_name', 191)->nullable()->default('');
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
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            foreach (['department_name', 'position', 'backend_role'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
