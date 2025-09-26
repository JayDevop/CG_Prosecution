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
        Schema::create('biodata_of_officer_curator', function (Blueprint $table) {
            $table->id();
            $table->string('image_name', 100)->charset('utf8')->nullable();
            $table->string('image_path', 255)->charset('utf8')->nullable();
            $table->string('file_name', 255)->charset('utf8')->nullable();
            $table->string('file_path', 255)->charset('utf8')->nullable();
            $table->string('fullname_english', 500)->charset('utf8')->nullable();
            $table->string('fullname_hindi', 500)->nullable();
            $table->string('designation', 100)->charset('utf8')->nullable();
            $table->string('office', 255)->charset('utf8')->nullable();
            $table->string('email', 40)->charset('utf8')->nullable();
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
        Schema::dropIfExists('biodata_of_officer_curator');
    }
};
