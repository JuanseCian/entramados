<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervencion extends Model
{
    use HasFactory;

    protected $table = 'intervenciones';

    protected $fillable = [
        'fecha',
        'legajo_id',
        'tipo_intervencion_id',
        'derivacion_id',
        'problematica_id',
        'sub_problematica_id',
        'tipo_intervencion_id',
        'descripcion',
    ];

    public function tipoIntervencion()
    {
        return $this->belongsTo(
            TipoIntervencion::class, 'tipo_intervencion_id');
    }
    
    public function legajo()
    {
        return $this->belongsTo(Legajo::class);
    }

    public function derivacion()
    {
        return $this->belongsTo(Derivacion::class, 'derivacion_id');
    }
    public function actas()
{
    return $this->hasMany(Acta::class, 'intervencion_id');
}

    public function problematica()
    {
        return $this->belongsTo(Problematica::class, 'problematica_id');
    }

    public function subProblematica()
    {
        return $this->belongsTo(SubProblematica::class, 'sub_problematica_id');
    }
}   
