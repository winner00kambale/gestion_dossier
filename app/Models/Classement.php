<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classement extends Model
{
    use HasFactory;

    protected $table = 'classements';

    protected $fillable = ['num_dossier','code_classeur'];

    public function re() {
        return $this->belongsTo(RE::class, 'num_dossier', 'num_dossier');
    }

    public function classeur() {
        return $this->belongsTo(Classeur::class, 'code_classeur', 'code_classeur');
    }
}
