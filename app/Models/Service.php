<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Company;
use App\Models\Order;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'services';

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'company_id'
    ];

    /**
     * Relación belongsTo con Category
     * Foreign key: category_id
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }


    /**
     * Relación belongsTo con Company
     * Foreign key: company_id
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }


    /**
     * Relación hasMany con Cart
     * Foreign key: service_id
     */
    public function carts()
    {
        return $this->hasMany(Cart::class, 'service_id');
    }


    /**
     * Relación hasMany con Order
     * Foreign key: service_id
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'service_id');
    }
}
