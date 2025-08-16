<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NiveauEtagere extends Model
{
    use HasFactory;

    protected $table = 'niveau_etageres';
    protected $primaryKey = 'code_niveau';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['designation','code_etagere'];

    public function etagere() {
        return $this->belongsTo(Etagere::class, 'code_etagere', 'code_etagere');
    }

    public function classeurs() {
        return $this->hasMany(Classeur::class, 'code_niveau', 'code_niveau');
    }
}
