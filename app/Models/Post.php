<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 

class Post extends Model
{
    protected $table = 'productos';
   
    protected $fillable = [
        'codigo', 
        'nombre', 
        'categoria', 
        'precio', 
        'stock'
    ];
}
