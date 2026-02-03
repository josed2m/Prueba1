<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Carrera;

class Carrera extends Model
{
    /** @use HasFactory<\Database\Factories\CarreraFactory> */
    use HasFactory;
    protected $fillable = ['nombre_carrera','descripcion'];

    public function alumno(){
        return $this->hasMany(related: Alumno::class)
    ;}
    //Relacion Uno a Uno con Alumno
}
