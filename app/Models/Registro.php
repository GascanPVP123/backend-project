<?php 

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Registro extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'registros';

    protected $fillable = [
        'nombre',
        'identificador_unico',
        'password',
        'google_id',
        'tipo_entidad',
        'url_imagen',
        'estado',
        'telefono',        
        'url_imagen',
        'direccion',        
        'fecha_nacimiento',  
        'genero',            
        'terminos_aceptados'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'etiquetas_o_categorias' => 'array', 
        'es_prioritario' => 'boolean',      
    ];
}