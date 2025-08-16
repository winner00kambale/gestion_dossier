<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classeur extends Model
{
    use HasFactory;

    protected $table = 'classeurs';
    protected $primaryKey = 'code_classeur';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['designation','code_niveau'];

    public function niveau() {
        return $this->belongsTo(NiveauEtagere::class, 'code_niveau', 'code_niveau');
    }

    public function classements() {
        return $this->hasMany(Classement::class, 'code_classeur', 'code_classeur');
    }
}
