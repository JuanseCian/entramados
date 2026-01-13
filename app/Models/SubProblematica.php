<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubProblematica extends Model
{
    use HasFactory;

    protected $table = 'sub_problematica';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'id_problematica',
    ];
    public function problematica()
    {
        return $this->belongsTo(Problematica::class, 'id_problematica'); // Asegúrate de usar el nombre correcto de la clave foránea
    }
}
