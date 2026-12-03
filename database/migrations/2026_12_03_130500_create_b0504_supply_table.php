<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0504_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('sku_code');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->unsignedInteger('lead_days')->default(0);
            $table->boolean('preferred')->default(false);
            $table->date('contract_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0504_supply');
    }
};
