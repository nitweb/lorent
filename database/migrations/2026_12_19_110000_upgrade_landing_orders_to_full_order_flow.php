<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_orders', function (Blueprint $table) {
            $table->string('email')->nullable()->after('phone');
            $table->string('division', 60)->default('')->after('address');
            $table->string('district', 60)->default('')->after('division');
            $table->string('area', 120)->default('')->after('district');
            $table->string('zone_label', 60)->default('')->after('zone');
            $table->string('delivery_time', 40)->nullable()->after('zone_label');
            $table->string('payment_method', 20)->default('cod')->after('delivery_time');
            $table->string('payment_status', 20)->default('unpaid')->after('payment_method');
            $table->decimal('discount', 12, 2)->default(0)->after('subtotal');
            $table->string('coupon_code', 40)->nullable()->after('discount');
            $table->string('courier', 30)->nullable()->after('total');
            $table->string('tracking_id', 80)->nullable()->after('courier');
            $table->text('admin_note')->nullable()->after('tracking_id');
        });

        Schema::create('landing_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landing_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('landing_page_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('name');
            $table->string('variant_label')->nullable();
            $table->string('sku', 80)->nullable();
            $table->string('image')->nullable();
            $table->decimal('unit_price', 12, 2);
            $table->decimal('old_price', 12, 2)->nullable();
            $table->decimal('cost_price', 12, 2)->nullable();
            $table->unsignedSmallInteger('quantity');
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });

        Schema::create('landing_order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landing_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('status', 20);
            $table->string('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $pages = DB::table('landing_pages')->get()->keyBy('id');

        DB::table('landing_orders')->orderBy('id')->each(function ($order) use ($pages) {
            $page = $pages[$order->landing_page_id] ?? null;
            $inside = $order->zone === 'inside';

            DB::table('landing_orders')->where('id', $order->id)->update([
                'zone' => $inside ? 'inside_dhaka' : 'outside_dhaka',
                'zone_label' => $inside ? 'Inside Dhaka' : 'Outside Dhaka',
                'status' => $order->status === 'confirmed' ? 'processing' : $order->status,
            ]);

            DB::table('landing_order_items')->insert([
                'landing_order_id' => $order->id,
                'landing_page_id' => $order->landing_page_id,
                'name' => $page->product_name ?? 'Product',
                'image' => $page ? url($page->image) : null,
                'unit_price' => $order->unit_price,
                'old_price' => $page->compare_price ?? null,
                'quantity' => $order->quantity,
                'line_total' => $order->subtotal,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
            ]);

            DB::table('landing_order_events')->insert([
                'landing_order_id' => $order->id,
                'status' => 'pending',
                'note' => 'Order placed',
                'created_at' => $order->created_at,
            ]);
        });

        Schema::table('landing_orders', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'unit_price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_order_events');
        Schema::dropIfExists('landing_order_items');

        Schema::table('landing_orders', function (Blueprint $table) {
            $table->dropColumn(['email', 'division', 'district', 'area', 'zone_label', 'delivery_time', 'payment_method', 'payment_status', 'discount', 'coupon_code', 'courier', 'tracking_id', 'admin_note']);
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
        });
    }
};
