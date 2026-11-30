<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Acta;
use App\Models\Genero;
use App\Models\Localidad;
use App\Models\Barrio;
use App\Models\CausaPenal;

class Legajo extends Model
{
    use SoftDeletes;

    protected $table = 'legajo';

    public $timestamps = true; // Activar timestamps para created_at y updated_at

    protected $fillable = [
        'numero',
        'nombre',
        'apellido',
        'dni',
        'fase',
        'detenido',
        'continua_proceso_penal',
        'fecha_aprehension',
        'fecha_ingreso',
        'motivo_ingreso',
        'id_referente_familiar',
        'id_cud',
        'id_encargado',
        'id_localidad',
        'fecha_nacimiento',
        'telefono',
        'direccion',
        'id_genero',
        'organismo_id',
        'id_barrio',
        'id_cud',
        'id_problematica',
        'id_sub',
        'updated_by', // Campo para registrar quién actualizó
        'deleted_by', // Campo para registrar quién eliminó
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'detenido' => 'boolean',
        'continua_proceso_penal' => 'boolean',
        'fecha_aprehension' => 'date',
    ];

    public function derivados()
    {
        return $this->hasMany(Derivado::class, 'legajo_id');
    }

    public function actas()
    {
        return $this->hasMany(Acta::class, 'id_legajo');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->deleted_by = auth()->user()->id ?? null;
            $model->save();
        });

        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id ?? null;
        });
    }

    public function cud()
    {
        return $this->belongsTo(Cud::class, 'id_cud');
    }
 

    public function causasPenales()
    {
        return $this->belongsToMany(
            CausaPenal::class,
            'legajo_causa_penal'
        )->withPivot('IPP', 'fecha', 'descripcion')
        ->withTimestamps();
    }
    public function barrio()
    {
        return $this->belongsTo(Barrio::class, 'id_barrio');
    }

    public function referentesFamiliares()
    {
        return $this->belongsToMany(
            ReferenteFamiliar::class,
            'legajo_referente',
            'legajo_id',
            'referente_familiar_id'
        )->withTimestamps();
    }
    
    public function intervenciones()
    {
        return $this->hasMany(Intervencion::class, 'legajo_id');
    }

    public function problematica()
    {
        return $this->belongsTo(Problematica::class, 'id_problematica');
    }

    public function sub_problematica() {
        return $this->belongsTo(SubProblematica::class, 'id_sub');
    }

    public function tipoIntervencion()
    {
        return $this->belongsTo(TipoIntervencion::class);
    }

    public function organismo()
    {
        return $this->belongsTo(Organismo::class);
    }

    public function escolaridad()
    {
        return $this->hasOne(Escolaridad::class, 'legajo_id');
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class, 'id_genero');
    }

    public function localidad()
    {
        return $this->belongsTo(Localidad::class, 'id_localidad');
    }

}
