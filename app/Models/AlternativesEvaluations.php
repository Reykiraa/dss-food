<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlternativesEvaluations extends Model
{
    use HasFactory;

    protected $table = 'alternatives_evaluations';

    protected $fillable = [
        'alternative_code',
        'criteria_code',
        'value',
    ];

    // Relasi ke model Alternatives
    public function alternative()
    {
        return $this->belongsTo(Alternatives::class, 'alternative_code', 'code');
    }

    // Relasi ke model Criteria
    public function criteria()
    {
        return $this->belongsTo(Criteria::class, 'criteria_code', 'code');
    }
}