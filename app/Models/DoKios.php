<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoKios extends Model
{
    use HasFactory;

    public function detail_do()
    {
        return $this->hasMany('App\Models\DetailSalesDo', 'id_do_kios');
    }

    public function do()
    {
        return $this->belongsTo('App\Models\SalesDo', 'id_sales_do');
    }
}
