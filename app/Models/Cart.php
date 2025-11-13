<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'carts';

    protected $fillable = [
        'quantity',
        'user_id',
        'product_id',
        'service_id'
    ];

    /**
     * Relación belongsTo con User
     * Foreign key: user_id
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    /**
     * Relación belongsTo con Product
     * Foreign key: product_id
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }


    /**
     * Relación belongsTo con Service
     * Foreign key: service_id
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
