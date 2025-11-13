<?php

namespace App\Models;

use App\Models\User;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'roles';

    protected $fillable = [
        'name'
    ];

    /**
     * Relación belongsToMany con User
     * Tabla pivot: roles_users
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'roles_users');
    }
}
