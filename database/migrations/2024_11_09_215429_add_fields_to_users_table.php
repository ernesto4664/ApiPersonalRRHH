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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombres')->after('id');
            $table->string('apellidos')->after('nombres');
            $table->string('rut')->unique()->after('apellidos');
            $table->string('fotografia')->nullable()->after('rut');
            $table->foreignId('region_id')->nullable()->constrained()->onDelete('set null')->after('fotografia');
            $table->foreignId('comuna_id')->nullable()->constrained()->onDelete('set null')->after('region_id');
            
            // Reemplaza el foreignId original de role_id con unsignedBigInteger
            $table->unsignedBigInteger('role_id')->nullable()->after('comuna_id');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
            
            $table->string('direccion')->nullable()->after('role_id');
            $table->string('telefono')->nullable()->after('direccion');
            $table->string('cargo')->nullable()->after('telefono');
            $table->text('descripcion')->nullable()->after('cargo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn([
                'nombres',
                'apellidos',
                'rut',
                'fotografia',
                'region_id',
                'comuna_id',
                'role_id',
                'direccion',
                'telefono',
                'cargo',
                'descripcion'
            ]);
        });
    }
};
