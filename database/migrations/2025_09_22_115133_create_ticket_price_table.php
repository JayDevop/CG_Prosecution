<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_ticket_price', function (Blueprint $table) {
            $table->id();
            $table->text('description')->nullable()->charset('utf8');
            $table->text('description_hindi')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->string('created_ip', 45)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_ip', 45)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_ticket_price');
    }
};
