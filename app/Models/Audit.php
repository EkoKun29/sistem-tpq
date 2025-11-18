<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;
    public function detail_audit()
    {
        return $this->hasMany('App\Models\DetailAudit', 'id_audit');
    }

    public function user(){
        return $this->belongsTo(User::class, 'id_user');
    }
}
