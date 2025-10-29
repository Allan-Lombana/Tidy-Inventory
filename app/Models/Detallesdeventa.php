<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detallesdeventa extends Model
{
    protected $primaryKey = 'id_detalles_venta';
    use HasFactory;
    public $timestamps = false;
}
