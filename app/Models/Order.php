<?php

namespace App\Models;

use App\Models\Company;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'orders';

    protected $fillable = [
        'date',
        'name_customer',
        'address',
        'phone',
        'status',
        'quantity',
        'user_id',
        'product_id',
        'service_id',
        'company_id'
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


    /**
     * Relación belongsTo con Company
     * Foreign key: company_id
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
