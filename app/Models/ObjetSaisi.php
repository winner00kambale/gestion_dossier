<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjetSaisi extends Model
{
    use HasFactory;

    protected $table = 'objet_saisis';
    protected $primaryKey = 'code_objet';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nature'];

    public function ross() {
        return $this->hasMany(ROS::class, 'code_objet', 'code_objet');
    }
}
