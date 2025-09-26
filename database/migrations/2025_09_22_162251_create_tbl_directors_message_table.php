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
        Schema::create('tbl_directors_message', function (Blueprint $table) {
            $table->id();
            $table->string('heading_hindi', 400)->nullable();
            $table->string('heading_english', 400)->nullable();
            $table->text('message_hindi')->nullable();
            $table->text('message_english')->nullable();
            $table->integer('created_by');
            $table->string('created_ip', 45)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->integer('updated_by')->nullable();
            $table->string('updated_ip', 45)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable();
            $table->datetime('updated_at')->nullable()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_directors_message');
    }
};
