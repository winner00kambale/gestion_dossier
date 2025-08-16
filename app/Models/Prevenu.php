<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prevenu extends Model
{
    use HasFactory;

    protected $table = 'prevenus';
    protected $primaryKey = 'num_prev';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nom','post_nom','prenom','sexe','telephone','adresse','profession','nationalite','etat_civil','conjoint','nbr_enfants','lieu_naiss','date_naiss','photo'
    ];

    public function attributions() {
        return $this->hasMany(Attribution::class, 'num_prev', 'num_prev');
    }
}
