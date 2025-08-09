<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $primaryKey = 'id_order';
    protected $fillable = ['product_id', 'sales_id', 'quantity', 'store_id', 'quantity', 'total_price', 'status', 'payment_file', 'delivery_status', 'delivery_date'];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id_product');
    }
    public function sales()
    {
        return $this->belongsTo(User::class, 'sales_id', 'id_user');
    }
    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'id_store');
    }
}
