<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Alumno;

class Alumno extends Model
{
    /** @use HasFactory<\Database\Factories\AlumnoFactory> */
    use HasFactory;
    protected $fillable = ['nombre','email','telefono','direccion', 'numero_cuenta','ingreso'];

    public function carrera(){
        return $this->hasOne(related: Carrera::class)
    ;}
    //Relacion Uno a Uno con Carrera

    public function cursos(){
        return $this->belongsToMany(Curso::class);
    ;}
    //Relacion Uno a Muchos con Curso
}
