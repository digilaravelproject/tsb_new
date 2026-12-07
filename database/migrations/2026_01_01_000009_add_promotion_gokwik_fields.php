<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            if (! Schema::hasColumn('coupons', 'usage_limit_per_customer')) {
                $table->integer('usage_limit_per_customer')->nullable()->after('usage_limit');
            }
            if (! Schema::hasColumn('coupons', 'max_discount_amount')) {
                $table->decimal('max_discount_amount', 10, 2)->nullable()->after('amount');
            }
            if (! Schema::hasColumn('coupons', 'exclude_sale_items')) {
                $table->boolean('exclude_sale_items')->default(false)->after('maximum_spend');
            }
            if (! Schema::hasColumn('coupons', 'payment_mode')) {
                $table->string('payment_mode', 20)->default('all')->after('exclude_sale_items');
            }
            if (! Schema::hasColumn('coupons', 'auto_apply')) {
                $table->boolean('auto_apply')->default(false)->after('payment_mode');
            }
            if (! Schema::hasColumn('coupons', 'show_in_checkout')) {
                $table->boolean('show_in_checkout')->default(true)->after('auto_apply');
            }
            if (! Schema::hasColumn('coupons', 'first_order_only')) {
                $table->boolean('first_order_only')->default(false)->after('show_in_checkout');
            }
            if (! Schema::hasColumn('coupons', 'description')) {
                $table->string('description', 500)->nullable()->after('name');
            }
        });

        Schema::table('offers', function (Blueprint $table) {
            if (! Schema::hasColumn('offers', 'show_banner')) {
                $table->boolean('show_banner')->default(true)->after('banner_image');
            }
            if (! Schema::hasColumn('offers', 'show_countdown')) {
                $table->boolean('show_countdown')->default(false)->after('show_banner');
            }
            if (! Schema::hasColumn('offers', 'payment_mode')) {
                $table->string('payment_mode', 20)->default('all')->after('show_countdown');
            }
            if (! Schema::hasColumn('offers', 'auto_apply')) {
                $table->boolean('auto_apply')->default(true)->after('payment_mode');
            }
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $cols = array_filter([
                'usage_limit_per_customer',
                'max_discount_amount',
                'exclude_sale_items',
                'payment_mode',
                'auto_apply',
                'show_in_checkout',
                'first_order_only',
                'description',
            ], fn ($c) => Schema::hasColumn('coupons', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('offers', function (Blueprint $table) {
            $cols = array_filter([
                'show_banner',
                'show_countdown',
                'payment_mode',
                'auto_apply',
            ], fn ($c) => Schema::hasColumn('offers', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
