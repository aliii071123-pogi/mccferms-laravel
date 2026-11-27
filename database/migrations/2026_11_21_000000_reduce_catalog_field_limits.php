<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('name', 75)->change();
            $table->string('location', 150)->change();
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->string('name', 75)->change();
            $table->string('category', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('name', 120)->change();
            $table->string('location', 160)->change();
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->string('name', 120)->change();
            $table->string('category', 80)->nullable()->change();
        });
    }
};
