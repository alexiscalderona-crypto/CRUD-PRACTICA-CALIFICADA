<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $fillable = ['laboratorio_id', 'nombre', 'codigo', 'estado', 'imagen'];

    protected $appends = ['imagen_url'];

    public function laboratorio()
    {
        return $this->belongsTo(Laboratorio::class);
    }

    public function getImagenUrlAttribute()
    {
        return $this->imagen ? asset('storage/' . $this->imagen) : null;
    }
}
