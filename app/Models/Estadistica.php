<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estadistica extends Model
{
    use HasFactory;

    public function problematica()
    {
        return $this->belongsTo(Problematica::class);
    }

    public function subProblematica()
    {
        return $this->belongsTo(SubProblematica::class);
    }

}
