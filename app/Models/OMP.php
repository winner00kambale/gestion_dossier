<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OMP extends Model
{
    use HasFactory;

    protected $table = 'omps';
    protected $primaryKey = 'matricule';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nom', 'post_nom', 'prenom', 'sexe', 'telephone', 'code_grade'];

    public function grade() {
        return $this->belongsTo(Grade::class, 'code_grade', 'code_grade');
    }

    public function attributions() {
        return $this->hasMany(Attribution::class, 'matricule', 'matricule');
    }
}
