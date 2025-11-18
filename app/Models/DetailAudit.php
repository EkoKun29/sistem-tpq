<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailAudit extends Model
{
    use HasFactory;

    public function audit()
    {
        return $this->belongsTo('App\Models\Audit', 'id_Audit');
    }

}
