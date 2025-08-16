<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RD extends Model
{
    use HasFactory;

    protected $table = 'rds';

    protected $fillable = ['num_rmp','date_detention','date_map','date_odp','date_oc','observation'];

    public function rmp() {
        return $this->belongsTo(RMP::class, 'num_rmp', 'num_rmp');
    }
}
