<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrosEliminados extends Model
{
    use HasFactory;

    protected $table = 'registros_eliminados'; // Nombre de la tabla en la base de datos

    // Campos que se pueden asignar en masa
    protected $fillable = [
        'tabla',        // Nombre de la tabla de origen
        'registro',     // Registro eliminado (en formato JSON)
        'deleted_by',   // ID del usuario que eliminó el registro
        'deleted_at',   // Fecha de eliminación
        'motivo',       // Motivo de la eliminación
    ];
}
