<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create coupons table
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percent']);
            $table->double('value');
            $table->date('expiry_date')->nullable();
            $table->double('min_order_value')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // 2. Add columns to bills table
        Schema::table('bills', function (Blueprint $table) {
            $table->double('discount')->default(0)->after('shipping_fee');
            $table->string('coupon_code')->nullable()->after('discount');
        });

        // 3. Insert some test coupons
        DB::table('coupons')->insert([
            [
                'code' => 'GIAM20K',
                'type' => 'fixed',
                'value' => 20000,
                'min_order_value' => 100000,
                'expiry_date' => date('Y-12-31'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'BANHNGON',
                'type' => 'percent',
                'value' => 10,
                'min_order_value' => 0,
                'expiry_date' => date('Y-12-31'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LINHAN50K',
                'type' => 'fixed',
                'value' => 50000,
                'min_order_value' => 500000,
                'expiry_date' => date('Y-12-31'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['discount', 'coupon_code']);
        });
    }
};
