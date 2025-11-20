<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable =['nombre_completo','precio','foto','estatus'];

    //un producto aparece en muchos PedidoDetalle
    public function PedidoDetalle()
    { 
       return $this->hasMany(PedidoDetalle::class); 
     }
}
