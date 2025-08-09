<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOut extends Model
{
    //
    protected $primaryKey = 'id_product_out';
    protected $fillable = ['product_id', 'quantity', 'previous_stock', 'current_stock'];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id_product');
    }
}
