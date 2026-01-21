<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barrio extends Model
{
    use HasFactory;

    protected $table = 'barrio';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'id_localidad',
    ];

    public function localidad()
    {
        return $this->belongsTo(Localidad::class, 'id_localidad');
    }
}
