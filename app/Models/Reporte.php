<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    use HasFactory;

    protected $table = 'reporte';

    public $timestamps = false;

    protected $primaryKey = 'id_reporte';

    protected $fillable = [
        'id_usuario',
        'id_oferta',
        'tipo',
        'motivo',
        'estado',
        'fecha_creacion',
        'fecha_resolucion',
        'id_admin_resolucion',
        'sancion_tipo',
        'sancion_hasta',
    ];

    protected $casts = [
        'sancion_hasta' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function oferta()
    {
        return $this->belongsTo(Oferta::class, 'id_oferta', 'id_oferta');
    }

    public function adminResolucion()
    {
        return $this->belongsTo(Usuario::class, 'id_admin_resolucion', 'id_usuario');
    }
}
