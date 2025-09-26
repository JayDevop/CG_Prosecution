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
        Schema::create('tbl_introduction', function (Blueprint $table) {
            $table->id('id')->autoIncrement();
            $table->string('heading_hindi', 200)->nullable();
            $table->string('heading_english', 200)->nullable();
            $table->text('introduction_hindi')->nullable();
            $table->text('introduction_english')->nullable();
            $table->integer('created_by')->nullable();
            $table->string('created_ip', 45)->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->integer('updated_by')->nullable();
            $table->string('updated_ip', 45)->nullable();
            $table->datetime('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_introduction');
    }
};
