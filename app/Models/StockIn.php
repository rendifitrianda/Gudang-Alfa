<?php

namespace App\Models;

use App\Models\User;
use App\Models\Product;
use App\Models\Suplier;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    protected $table = 'stock_ins';
    protected $fillable = ['product_id','warehouse_id','user_id','quantity','date'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function suplier()
    {
        return $this->belongsTo(Suplier::class);
    }

}
