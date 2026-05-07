<?php

namespace App\Models;

use App\Models\Stock;
use App\Models\StockIn;
use App\Models\Suplier;
use App\Models\Category;
use App\Models\Stockout;
use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name','barcode','category_id','suplier_id','price','description'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function suplier()
    {
        return $this->belongsTo(Suplier::class);
    }

    public function stock()
    {
        return $this->hasMany(Stock::class);
    }

    public function stockIn()
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function stockOut()
    {
        return $this->hasMany(Stockout::class);
    }

}
