<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros', function (Blueprint $table) {
            $table->id();
            
            $table->enum('tipo_entidad', ['usuario', 'paciente', 'producto', 'cliente']);
            $table->string('nombre');
            $table->string('identificador_unico')->unique(); 
            $table->string('password')->nullable(); 
            
            $table->string('estado')->default('activo'); 
            $table->boolean('es_prioritario')->default(false); 
            $table->json('etiquetas_o_categorias')->nullable(); 
            $table->string('url_imagen')->nullable(); 
            
            $table->string('google_id')->nullable();
            $table->text('biografia_o_descripcion')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};