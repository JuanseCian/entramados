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
        'id_legajo',
        'ruta',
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

    public function legajo()
    {
        return $this->belongsTo(Legajo::class, 'id_legajo');
    }
}
