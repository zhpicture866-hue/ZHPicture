<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zhpicture.crm_scripts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->unsignedInteger('position')->default(1);
            $table->boolean('is_active')->default(true);
            $table->string('stage', 50)->default('INTERAKSI')->index();
            $table->unsignedSmallInteger('mode')->nullable();
            $table->timestamps();
        });

        Schema::create('zhpicture.crm_script_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crm_script_id')
                ->constrained('zhpicture.crm_scripts')
                ->cascadeOnDelete();
            $table->uuid('customer_id');
            $table->timestamp('sent_at');
            $table->unique(['crm_script_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zhpicture.crm_script_sends');
        Schema::dropIfExists('zhpicture.crm_scripts');
    }
};
