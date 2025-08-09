<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductIn extends Model
{
    //
    protected $primaryKey = 'id_product_in';
    protected $fillable = ['product_id', 'quantity', 'previous_stock', 'current_stock'];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id_product');
    }
}
