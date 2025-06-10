<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan ini

class Criteria extends Model
{
    use HasFactory;

    protected $primaryKey = 'code';
    protected $keyType = 'string';
    protected $table = 'criterias';

    protected $fillable = [
        'code',
        'label',
        'weight',
        'attribute'
    ];

    public function evaluations(): HasMany
    {
        return $this->hasMany(AlternativesEvaluations::class, 'criteria_code', 'code');
    }
}