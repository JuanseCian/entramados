<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Problematica extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'problematica';

    protected $fillable = [
        'nombre',
        'updated_by',
        'deleted_by'
    ];

    // Activar timestamps
    public $timestamps = true;

    // Función boot para manejar las actualizaciones de 'updated_by' y 'deleted_by'
    protected static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            $model->updated_by = Auth::id(); // Registrar el usuario que actualiza
        });

        static::deleting(function ($model) {
            $model->deleted_by = Auth::id(); // Registrar el usuario que elimina
            $model->save(); // Guardar los cambios antes de eliminar
        });
    }

    // Relación con SubProblematicas
    public function subProblematicas()
    {
        return $this->hasMany(SubProblematica::class, 'id_problematica');
    }
}


