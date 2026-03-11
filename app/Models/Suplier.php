<?php

namespace App\Models;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Database\Eloquent\Model;

class Suplier extends Model
{
    protected $table = 'supliers';
    protected $fillable = ['name', 'phone', 'address'];

    public function product()
    {
        return $this->hasMany(Product::class);
    }

    public function stockIn()
    {
        return $this->hasMany(StockIn::class);
    }
}
