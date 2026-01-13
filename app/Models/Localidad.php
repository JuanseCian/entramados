<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Localidad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'localidad';

    public $timestamps = true; // Activar timestamps para created_at y updated_at

    protected $fillable = [
        'nombre',
        'codigo_postal',
        'id_provincia',
        'updated_by', // Campo para registrar quién actualizó
        'deleted_by', // Campo para registrar quién eliminó
    ];

    protected $dates = ['deleted_at']; // Manejo de soft deletes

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
}
