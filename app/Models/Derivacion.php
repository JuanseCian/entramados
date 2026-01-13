<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Derivacion extends Model
{
    use HasFactory;

    protected $table = 'derivacion';

    protected $fillable = [
        'descripcion',
    ];

    /**
     * Una derivación puede estar en muchas intervenciones
     */
    public function intervenciones()
    {
        return $this->hasMany(Intervencion::class, 'derivacion_id');
    }
}
