<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlternativesEvaluations extends Model
{
    use HasFactory;

    protected $table = 'alternatives_evaluations';

    protected $fillable = [
        'alternative_id',
        'criteria_id',
        'value',
    ];

    // Relasi ke model Alternatives
    public function alternative()
    {
        return $this->belongsTo(Alternatives::class, 'alternative_id', 'id');
    }

    // Relasi ke model Criteria
    public function criteria()
    {
        return $this->belongsTo(Criteria::class, 'criteria_id', 'id');
    }
}