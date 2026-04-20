<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;

class Acta extends Model
{
    use SoftDeletes;

    protected $table = 'actas';

     protected $fillable = [
        'nombre',
        'ruta',
        'id_legajo',
        'intervencion_id',
        'updated_by',
        'deleted_by'
    ];

    protected static function booted()
    {
        static::deleting(function ($acta) {

            // Solo eliminar archivo físico si es borrado definitivo
            if ($acta->isForceDeleting()) {
                $ruta = public_path($acta->ruta);

                if (File::exists($ruta)) {
                    File::delete($ruta);
                }
            }
        });
    }
     public function intervencion()
    {
        return $this->belongsTo(Intervencion::class, 'intervencion_id');
    }
    public function legajo()
    {
        return $this->belongsTo(Legajo::class, 'id_legajo');
    }
}
