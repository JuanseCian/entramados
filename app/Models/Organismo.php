<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organismo extends Model
{
    protected $fillable = ['descripcion'];

    public function legajos()
    {
        return $this->hasMany(Legajo::class);
    }
}