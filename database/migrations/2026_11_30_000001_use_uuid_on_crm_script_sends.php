<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Berhenti jika ternyata sudah ada data, agar tidak terhapus
        if (DB::table('zhpicture.crm_script_sends')->exists()) {
            throw new RuntimeException('crm_script_sends berisi data, migration dibatalkan.');
        }

        Schema::drop('zhpicture.crm_script_sends');
        $this->createTable('uuid');
    }

    public function down(): void
    {
        Schema::drop('zhpicture.crm_script_sends');
        $this->createTable('unsignedBigInteger');
    }

    private function createTable(string $idType): void
    {
        Schema::create('zhpicture.crm_script_sends', function (Blueprint $table) use ($idType) {
            $table->id();
            $table->foreignId('crm_script_id')->constrained()->cascadeOnDelete();
            $table->{$idType}('customer_id');
            $table->timestamp('sent_at');
            $table->unique(['crm_script_id', 'customer_id']);
        });
    }
};
