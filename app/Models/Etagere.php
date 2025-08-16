<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etagere extends Model
{
    use HasFactory;

    protected $table = 'etageres';
    protected $primaryKey = 'code_etagere';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['designation'];

    public function niveaux() {
        return $this->hasMany(NiveauEtagere::class, 'code_etagere', 'code_etagere');
    }
}
