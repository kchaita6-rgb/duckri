<?php

/*
|--------------------------------------------------------------------------
| Migration: ตรวจสอบและสร้างตารางเดิม (Legacy) ของ DuckRiders ให้ครบ
|--------------------------------------------------------------------------
| ทำให้สามารถรันเทสต์บน SQLite เปล่าได้ และทำงานร่วมกับ MySQL Production เดิมได้อย่างปลอดภัย
| ครอบคลุม users (คอลัมน์เสริม), product*, solution*, link_program, blog, purchase_order,
| relate_order_product, quatation (สะกดตามชื่อเดิมในระบบ), address และ contacts
| ข้อควรระวัง: เมธอด down() จงใจปล่อยว่างเพื่อป้องกันการลบตารางข้อมูลจริงโดยไม่ตั้งใจ
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnsureLegacyTablesExist extends Migration
{
    /**
     * Run the migrations.
     *
     * Ensures all legacy tables and extended user columns exist safely on both
     * fresh SQLite test databases and existing MySQL production databases.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'username')) {
                    $table->string('username', 255)->nullable()->default('');
                }
                if (!Schema::hasColumn('users', 'prefix')) {
                    $table->string('prefix', 32)->nullable()->default('');
                }
                if (!Schema::hasColumn('users', 'firstname')) {
                    $table->string('firstname', 64)->nullable()->default('');
                }
                if (!Schema::hasColumn('users', 'surname')) {
                    $table->string('surname', 64)->nullable()->default('');
                }
                if (!Schema::hasColumn('users', 'phone')) {
                    $table->string('phone', 20)->nullable()->default('');
                }
                if (!Schema::hasColumn('users', 'level')) {
                    $table->tinyInteger('level')->default(1);
                }
                if (!Schema::hasColumn('users', 'user_type')) {
                    $table->tinyInteger('user_type')->default(1);
                }
                if (!Schema::hasColumn('users', 'status')) {
                    $table->tinyInteger('status')->default(1);
                }
                if (!Schema::hasColumn('users', 'email_verify')) {
                    $table->integer('email_verify')->default(0);
                }
                if (!Schema::hasColumn('users', 'email_verified_at')) {
                    $table->timestamp('email_verified_at')->nullable();
                }
                if (!Schema::hasColumn('users', 'remember_token')) {
                    $table->string('remember_token', 100)->nullable();
                }
            });
        }

        if (!Schema::hasTable('product_type')) {
            Schema::create('product_type', function (Blueprint $table) {
                $table->id();
                $table->string('name', 64);
            });
        }

        if (!Schema::hasTable('product_category')) {
            Schema::create('product_category', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_type_id')->default(0);
                $table->string('name', 64);
            });
        }

        if (!Schema::hasTable('product_brand')) {
            Schema::create('product_brand', function (Blueprint $table) {
                $table->id();
                $table->string('name', 64);
            });
        }

        if (!Schema::hasTable('product')) {
            Schema::create('product', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_type_id')->default(0);
                $table->unsignedBigInteger('product_category_id')->default(0);
                $table->unsignedBigInteger('product_brand_id')->default(0);
                $table->string('name', 256);
                $table->integer('amount_units')->default(0);
                $table->string('model_name', 256)->nullable()->default('');
                $table->float('original_price')->default(0);
                $table->float('sale_price')->default(0);
                $table->string('about', 256)->nullable()->default('');
                $table->text('description')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('product_picture')) {
            Schema::create('product_picture', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->tinyInteger('type')->default(1);
                $table->string('name', 256);
            });
        }

        if (!Schema::hasTable('solution')) {
            Schema::create('solution', function (Blueprint $table) {
                $table->id();
                $table->string('name', 256);
                $table->float('price')->default(0);
                $table->string('about', 1024)->nullable()->default('');
                $table->text('description')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('solution_picture')) {
            Schema::create('solution_picture', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('solution_id');
                $table->string('name', 256);
            });
        }

        if (!Schema::hasTable('link_program')) {
            Schema::create('link_program', function (Blueprint $table) {
                $table->id();
                $table->string('program_name', 256);
                $table->string('link', 512);
                $table->tinyInteger('level')->default(1);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog')) {
            Schema::create('blog', function (Blueprint $table) {
                $table->id();
                $table->string('title', 256);
                $table->string('description', 1024)->nullable()->default('');
                $table->text('content')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->string('img', 1024)->nullable()->default('');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('purchase_order')) {
            Schema::create('purchase_order', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->default(0);
                $table->string('order_number', 16)->nullable()->default('');
                $table->string('first_name', 64)->nullable()->default('');
                $table->string('last_name', 64)->nullable()->default('');
                $table->string('address1', 256)->nullable()->default('');
                $table->string('address2', 256)->nullable()->default('');
                $table->string('address3', 256)->nullable()->default('');
                $table->string('postcode', 16)->nullable()->default('');
                $table->string('phone', 20)->nullable()->default('');
                $table->string('email', 256)->nullable()->default('');
                $table->float('sub_total')->default(0);
                $table->float('vat')->default(0);
                $table->float('total_cost')->default(0);
                $table->tinyInteger('status')->default(0);
                $table->unsignedBigInteger('staff_id')->nullable()->default(0);
                $table->string('img_pay_slip', 512)->nullable()->default('');
                $table->timestamps();
            });
        } else {
            Schema::table('purchase_order', function (Blueprint $table) {
                if (!Schema::hasColumn('purchase_order', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->default(0);
                }
                if (!Schema::hasColumn('purchase_order', 'img_pay_slip')) {
                    $table->string('img_pay_slip', 512)->nullable()->default('');
                }
            });
        }

        if (!Schema::hasTable('relate_order_product')) {
            Schema::create('relate_order_product', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('purchase_order_id');
                $table->unsignedBigInteger('product_id');
                $table->integer('amount')->default(1);
                $table->float('price')->default(0);
            });
        } else {
            Schema::table('relate_order_product', function (Blueprint $table) {
                if (!Schema::hasColumn('relate_order_product', 'price')) {
                    $table->float('price')->default(0);
                }
            });
        }

        if (!Schema::hasTable('quatation')) {
            Schema::create('quatation', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->default(0);
                $table->string('name', 256);
                $table->string('email', 256);
                $table->unsignedBigInteger('solution_id')->nullable()->default(0);
                $table->text('detail')->nullable();
                $table->tinyInteger('status')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('address')) {
            Schema::create('address', function (Blueprint $table) {
                $table->id();
                $table->string('first_name', 64)->nullable()->default('');
                $table->string('last_name', 64)->nullable()->default('');
                $table->unsignedBigInteger('user_id');
                $table->string('address1', 256);
                $table->string('address2', 256)->nullable()->default('');
                $table->string('address3', 256)->nullable()->default('');
                $table->string('postcode', 16)->nullable()->default('');
                $table->string('phone', 20)->nullable()->default('');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('phone');
                $table->timestamps();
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
        // Legacy tables are preserved on rollback to prevent accidental data loss.
    }
}
