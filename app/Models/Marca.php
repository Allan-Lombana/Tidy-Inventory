<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $primaryKey = 'id_marca';
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'nombre_marca', 
    ];
}
