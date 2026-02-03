<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Curso;

class Curso extends Model
{
    /** @use HasFactory<\Database\Factories\CursoFactory> */
    use HasFactory;
    protected $fillable = ['nombre_curso','descripcion'];

    public function alumno(){
        return $this->belongsToMany(Alumno::class);
    ;}
    //Relacion Uno a Muchos con Curso
}
