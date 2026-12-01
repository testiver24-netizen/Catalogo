<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;
      protected $fillable=[
          'categoria_id',
            'nombre',
            'codigo',
            'descripcion',
            'precio_compra',
            'precio_venta',
           'stock',
           'stock_minimo',
         'estado',
         'imagen',
    ];
    // Tipamos los datos para que Laravel los devuelva con el formato correcto
    protected $casts = [
        'precio_compra' => 'float',
        'precio_venta' => 'float',
        'stock' => 'integer',
        'stock_minimo' => 'integer',
        'estado' => 'boolean', 
    ];


    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
    public function fotos(){
        return $this->hasMany(ProductoFoto::class);
    }
}
