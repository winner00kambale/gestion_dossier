<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RI extends Model
{
    use HasFactory;

    protected $table = 'ris';

    protected $fillable = ['num_rmp','date_inscription','libelle','provenance','suite_donnee','observation'];

    public function rmp() {
        return $this->belongsTo(RMP::class, 'num_rmp', 'num_rmp');
    }
}
