<?php

namespace App\Models;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $table = 'warehouses';
    protected $fillable = ['name', 'location'];

    public function stock()
    {
        return $this->hasMany(Stock::class);
    }
}
