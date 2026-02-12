<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Legajo;
class CausaPenal extends Model
{
    protected $table = 'causa_penal';
    protected $fillable = ['nombre', 'articulo'];

    public function legajos()
    {
        return $this->belongsToMany(
            Legajo::class,
            'legajo_causa_penal',
            'causa_penal_id',
            'legajo_id'
        );
    }
}
