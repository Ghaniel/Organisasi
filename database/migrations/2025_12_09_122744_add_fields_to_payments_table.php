<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('schedule_id')->nullable()->after('order_id');
            $table->integer('qty')->default(1)->after('schedule_id');
            $table->integer('total')->default(0)->after('qty');
            $table->enum('status', ['pending', 'paid'])->default('pending')->after('total');
            $table->foreign('schedule_id')->references('id')->on('schedules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['order_id', 'qty', 'total', 'status']);
        });
    }
};
