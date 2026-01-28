<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferenteFamiliar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'referente_familiar';

    public $timestamps = true; // Activar timestamps para created_at y updated_at

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'dni',
        'edad',
        'estado_civil',
        'representante',
        'direccion',
        'relacion',
        'id_localidad',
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

    // Define la relación con Localidad
    public function localidad()
    {
        return $this->belongsTo(Localidad::class, 'id_localidad');
    }
     public function legajos()
    {
        return $this->belongsToMany(
            Legajo::class,
            'legajo_referente',
            'referente_familiar_id',
            'legajo_id'
        )->withTimestamps();
    }
}
