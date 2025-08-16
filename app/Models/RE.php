<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RE extends Model
{
    use HasFactory;

    protected $table = 'res';
    protected $primaryKey = 'num_dossier';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['date_entree','motif','concerne','observation'];

    public function rmp() {
        return $this->hasOne(RMP::class, 'num_dossier', 'num_dossier');
    }

    public function classements() {
        return $this->hasMany(Classement::class, 'num_dossier', 'num_dossier');
    }
}
