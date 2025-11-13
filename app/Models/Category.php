<?php

namespace App\Models;

use App\Models\Company;
use App\Models\Product;
use App\Models\Service;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'categories';

    protected $fillable = [
        'name',
        'description',
        'company_id'
    ];

    /**
     * Relación belongsTo con Company
     * Foreign key: company_id
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }


    /**
     * Relación hasMany con Service
     * Foreign key: category_id
     */
    public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }


    /**
     * Relación hasMany con Product
     * Foreign key: category_id
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
