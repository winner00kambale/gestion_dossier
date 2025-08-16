<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'grades';
    protected $primaryKey = 'code_grade';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['description'];

    public function omps() {
        return $this->hasMany(OMP::class, 'code_grade', 'code_grade');
    }
}
