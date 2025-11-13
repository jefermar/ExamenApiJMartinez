<?php

namespace App\Models;

use App\Models\Delivery;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'vehicles';

    protected $fillable = [
        'brand',
        'model',
        'year',
        'plate',
        'type',
        'delivery_id'
    ];

    /**
     * Relación belongsTo con Delivery
     * Foreign key: delivery_id
     */
    public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'delivery_id');
    }
}
