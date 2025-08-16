<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RMP extends Model
{
    use HasFactory;

    protected $table = 'rmps';
    protected $primaryKey = 'num_rmp';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['num_dossier','di','da','map','odp','oc','observation'];

    public function re() {
        return $this->belongsTo(RE::class, 'num_dossier', 'num_dossier');
    }

    public function ris() {
        return $this->hasMany(RI::class, 'num_rmp', 'num_rmp');
    }

    public function rds() {
        return $this->hasMany(RD::class, 'num_rmp', 'num_rmp');
    }

    public function ross() {
        return $this->hasMany(ROS::class, 'num_rmp', 'num_rmp');
    }
}
