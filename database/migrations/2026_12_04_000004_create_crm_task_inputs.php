<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zhpicture.crm_task_inputs', function (Blueprint $table) {
            $table->id();
            $table->uuid('customer_id');
            $table->string('tab', 30);
            $table->string('kanal', 20);
            $table->text('catatan');
            $table->date('jadwal_berikutnya')->nullable();
            $table->uuid('staff_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['customer_id', 'tab']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zhpicture.crm_task_inputs');
    }
};
