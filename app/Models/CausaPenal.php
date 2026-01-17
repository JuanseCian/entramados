<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CausaPenal extends Model
{
    use HasFactory;

    protected $table = 'causa_penal';
  
    protected $fillable = [
        'nombre',
        'articulo',
    ];

    public $timestamps = true;
}
