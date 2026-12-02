<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zhpicture.crm_customer_replies', function (Blueprint $table) {
            $table->id();
            $table->uuid('customer_id')->unique();
            $table->timestamp('replied_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zhpicture.crm_customer_replies');
    }
};
