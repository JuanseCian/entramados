<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Derivado extends Model
{
    protected $table = 'derivados';

    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'derivacion_id',
        'problematica_id',
        'fecha_derivacion',
        'incorporado',
        'motivo_no_incorporacion',
        'legajo_id',
    ];

    protected $casts = [
        'incorporado' => 'boolean',
        'fecha_derivacion' => 'date',
    ];

    public function derivacion()
    {
        return $this->belongsTo(Derivacion::class, 'derivacion_id');
    }

    public function problematica()
    {
        return $this->belongsTo(Problematica::class, 'problematica_id');
    }

    public function legajo()
    {
        return $this->belongsTo(Legajo::class, 'legajo_id');
    }
}
