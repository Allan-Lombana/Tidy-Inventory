<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{   
    protected $primaryKey = 'id_categoria';
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'nombre_categoria', 
    ];
}
