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

    public function normalizeWeighted(mixed $weight = null)
    {
        $criteria = $this->criteria()->first();

        if ($criteria->attribute == "cost") {
            $value = 1 / $this->value;
            $values = self::where('criteria_code', '=', $this->criteria_code)
                ->get('value')
                ->map(fn($v) => 1 / $v['value']);

            // untuk sum cost + optimal value
            $sum = $values->sum() + $values->max();
        } else {
            $value = $this->value;

            // untuk sum benefit + optimal value
            $sum = self::where('criteria_code', '=', $this->criteria_code)->sum('value') + self::where('criteria_code', '=', $this->criteria_code)->max('value');
        }

        return $value / $sum * ($weight != null ? $weight : $criteria->weight);
    }
}