<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ROS extends Model
{
    use HasFactory;

    protected $table = 'ross';

    protected $fillable = ['num_rmp','code_objet','quantite','nom_proprietaire','date_entree','lieu_de_garde','destinataire','observation'];

    public function rmp() {
        return $this->belongsTo(RMP::class, 'num_rmp', 'num_rmp');
    }

    public function objetSaisi() {
        return $this->belongsTo(ObjetSaisi::class, 'code_objet', 'code_objet');
    }
}
