<?php

namespace App\Models;
use App\Models\Role;
use App\Models\Region;
use App\Models\Comuna;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'users';
    protected $fillable = [
        'nombres',
        'apellidos',
        'rut',
        'fotografia',
        'email',
        'password',
        'region_id',
        'comuna_id',
        'role_id',
        'direccion',
        'telefono',
        'cargo',
        'descripcion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación muchos a uno con el modelo Role
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // Relación muchos a uno con el modelo Region
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    // Relación muchos a uno con el modelo Comuna
    public function comuna()
    {
        return $this->belongsTo(Comuna::class);
    }
}
