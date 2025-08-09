<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    //
    protected $primaryKey = 'id_store';
    protected $fillable = ['store_name', 'address', 'latitude', 'longitude', 'location_photo', 'sales_id', 'status', 'location_description'];
    public function sales()
    {
        return $this->belongsTo(User::class, 'sales_id', 'id_user');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'store_id', 'id_store');
    }
}
