<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ajuste extends Model
{
  protected $fillable = [
        'nombre_empresa',
        'descripcion_slogan',
        'whatsapp_numero',
        'telefono',
        'email',
        'direccion',
        'horario',
        'whatsapp_url',
        'facebook_url',
        'mapaSrc',
    ];
}
