<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribution extends Model
{
    use HasFactory;

    protected $table = 'attributions';
    protected $primaryKey = 'id_attrib';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['num_prev','matricule'];

    public function prevenu() {
        return $this->belongsTo(Prevenu::class, 'num_prev', 'num_prev');
    }

    public function omp() {
        return $this->belongsTo(OMP::class, 'matricule', 'matricule');
    }
}
