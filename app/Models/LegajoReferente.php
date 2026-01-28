<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegajoReferente extends Model
{
    protected $table = 'legajo_referente';

    protected $fillable = [
        'legajo_id',
        'referente_familiar_id',
    ];

    public $timestamps = true;

    /* Relaciones */

    public function legajo()
    {
        return $this->belongsTo(Legajo::class);
    }

    public function referenteFamiliar()
    {
        return $this->belongsTo(ReferenteFamiliar::class);
    }
}
