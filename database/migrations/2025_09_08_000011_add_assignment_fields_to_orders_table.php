<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('assigned_driver_id')->nullable()->after('customer_id')->constrained('drivers')->nullOnDelete()->cascadeOnUpdate();
            $table->dateTime('scheduled_pickup_at')->nullable()->after('pickup_at');
            $table->dateTime('scheduled_delivery_at')->nullable()->after('delivered_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_driver_id');
            $table->dropColumn(['scheduled_pickup_at', 'scheduled_delivery_at']);
        });
    }
};


