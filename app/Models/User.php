<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\Company;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Role;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'lastname',
        'email',
        'country',
        'phone'
    ];

    /**
     * Relación hasMany con Delivery
     * Foreign key: user_id
     */
    public function deliveries()
    {
        return $this->hasOne(Delivery::class, 'user_id');
    }


    /**
     * Relación hasMany con Company
     * Foreign key: user_id
     */
    public function companies()
    {
        return $this->hasOne(Company::class, 'user_id');
    }


    /**
     * Relación hasMany con Cart
     * Foreign key: user_id
     */
    public function carts()
    {
        return $this->hasMany(Cart::class, 'user_id');
    }


    /**
     * Relación hasMany con Order
     * Foreign key: user_id
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }


    /**
     * Relación belongsToMany con Role
     * Tabla pivot: roles_users
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_users');
    }
}
