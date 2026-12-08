<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntentoLoginAdmin extends Model
{
    protected $table = 'intentos_login_admin';

    public $timestamps = false;

    protected $fillable = [
        'email',
        'ip',
        'exitoso',
        'motivo',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'exitoso'    => 'boolean',
        'created_at' => 'datetime',
    ];
}
