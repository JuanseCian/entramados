<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cud extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cud'; // Nombre explícito de la tabla
    public $timestamps = true; // Activar las marcas de tiempo automáticas

    protected $fillable = [
        'numero_cud',
        'provincia',
        'observaciones',
        'vigencia',
        'vencimiento',
        'updated_by', // Campo para registrar quién actualizó
        'deleted_by', // Campo para registrar quién eliminó
    ];

    protected $dates = ['deleted_at'];

    public static function boot()
    {
        parent::boot();

        // Asignar el usuario que elimina el registro
        static::deleting(function ($model) {
            $model->deleted_by = auth()->user()->id ?? null;
            $model->save();
        });

        // Asignar el usuario que actualiza el registro
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id ?? null;
        });
    }
    
    public function legajo()
    {
        return $this->hasOne(Legajo::class, 'id_cud');
    }
}
