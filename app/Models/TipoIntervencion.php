<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoIntervencion extends Model
{
    use HasFactory;

    protected $table = 'tipo_intervencion';

    protected $fillable = [
        'nombre',
    ];

    public function intervenciones()
    {
        return $this->hasMany(Intervencion::class, 'tipo_intervencion_id');
    }
}
