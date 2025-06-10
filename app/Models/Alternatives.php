<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternatives extends Model
{
    use HasFactory;

    protected $primaryKey = 'code';
    protected $keyType = 'string';
    protected $table = 'alternatives';
    protected $fillable = ['code', 'label'];

    public function evaluations()
    {
        return $this->hasMany(AlternativesEvaluations::class, 'alternative_code', 'code');
    }
}