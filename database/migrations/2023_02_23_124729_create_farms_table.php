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
        Schema::create('farms', function (Blueprint $table) {
            $table->integer('commercial_register');
            $table->string('name');
            $table->string('sector_type');
            $table->string('village');
            $table->text('url');
            $table->integer('num_fields')->nullable(true);
            $table->integer('capacity_fields')->nullable(true);
            $table->integer('num_isolation_wards')->nullable(true);
            $table->integer('enworkers');
            $table->integer('outworkers');
            $table->integer('cultivated_area');
            $table->string('activity')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};
