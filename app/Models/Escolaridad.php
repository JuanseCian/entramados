<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escolaridad extends Model
{
    use HasFactory;

    protected $table = 'escolaridades';

    protected $fillable = [
        'legajo_id',
        'concurre',
        'institucion',
        'nivel',
        'anio',
        'direccion_institucion',
    ];

    public function legajo()
    {
        return $this->belongsTo(Legajo::class, 'legajo_id'); 
    }
}