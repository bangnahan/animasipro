<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->unsignedInteger('price');
            $table->unsignedInteger('compare_price')->nullable();
            $table->string('member_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_ref')->unique();
            $table->foreignId('product_id')->constrained();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->unsignedInteger('amount');
            // pending | paid | expired | failed | refund | error (gagal membuat transaksi Tripay)
            $table->string('status')->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->string('tripay_reference')->nullable()->unique();
            $table->string('payment_method')->nullable();
            $table->string('payment_name')->nullable();
            $table->string('pay_code')->nullable();
            $table->text('pay_url')->nullable();
            $table->text('checkout_url')->nullable();
            $table->text('qr_string')->nullable();
            $table->json('instructions')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('fbp')->nullable();
            $table->string('fbc')->nullable();
            $table->boolean('needs_review')->default(false);
            $table->text('review_note')->nullable();
            $table->timestamps();
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->default('tripay');
            $table->string('reference');
            $table->string('merchant_ref')->nullable()->index();
            $table->string('status');
            $table->longText('payload');
            $table->string('result')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique(['reference', 'status']);
        });

        Schema::create('capi_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->string('event_id')->unique();
            $table->string('event_name');
            $table->json('payload')->nullable();
            $table->string('status')->default('pending'); // pending | sent | failed | skipped
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->longText('response')->nullable();
            $table->string('test_event_code')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained();
            $table->string('to_email');
            $table->string('subject');
            $table->string('status')->default('queued'); // queued | sent | failed
            $table->string('message_id')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });

        DB::table('products')->insert([
            'sku' => 'ANIMASIPRO-KELAS',
            'name' => 'Animasipro · Kelas video animasi lewat chat di Claude',
            'price' => 97000,
            'compare_price' => 299000,
            'member_url' => null, // diambil dari env MEMBER_AREA_URL bila kosong
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('capi_events');
        Schema::dropIfExists('webhook_events');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
