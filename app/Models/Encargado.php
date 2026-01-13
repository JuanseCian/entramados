<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\RegistrosEliminados; // Agrega esta línea para importar el modelo

class Encargado extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'encargado';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'telefono',
        'direccion',
        'id_localidad',
        'updated_by', // Campo para registrar quién actualizó
        'deleted_by', // Campo para registrar quién eliminó
    ];

    protected $dates = ['deleted_at'];

    public static function boot()
    {
        parent::boot();

        // Asignar el usuario que elimina el registro
        static::deleting(function ($model) {
            $model->deleted_by = auth()->user()->id ?? null;
            $model->save();
        });

        // Asignar el usuario que actualiza el registro
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id ?? null;
        });
    }

    public function legajos()
    {
        return $this->hasMany(Legajo::class, 'id_encargado');
    }

    // Agrega un método para registrar eliminaciones en la tabla RegistrosEliminados
    public function registerDeletion($motivo)
    {
        RegistrosEliminados::create([
            'tabla' => 'encargado',
            'registro' => json_encode($this),
            'deleted_by' => auth()->id(),
            'deleted_at' => now(),
            'motivo' => $motivo,
        ]);
    }
}

