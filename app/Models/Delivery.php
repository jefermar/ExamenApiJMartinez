<?php

namespace App\Models;

use App\Models\User;
use App\Models\Vehicle;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'deliveries';

    protected $fillable = [
        'gender',
        'birth_date',
        'vehicle_type',
        'dni_document_front',
        'dni_document_back',
        'driving_license',
        'transit_license',
        'mandatory_insurance',
        'profile_photo',
        'user_id'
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
     * Relación hasMany con Vehicle
     * Foreign key: delivery_id
     */
    public function vehicles()
    {
        return $this->hasOne(Vehicle::class, 'delivery_id');
    }
}
