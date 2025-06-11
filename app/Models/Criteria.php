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

    public static function getOptimalRow() {
        $criterias = self::all();
        $values = [];

        foreach ($criterias as $criteria) {
            $evaluations = $criteria->evaluations()->get();
            $bestEvaluation = null;

            foreach ($evaluations as $evaluation) {
                if ($bestEvaluation == null) {
                    $bestEvaluation = $evaluation;
                }
                if ($criteria->attribute == "cost") {
                    if ($bestEvaluation->value > $evaluation->value) {
                        $bestEvaluation = $evaluation;
                    }
                } else if ($bestEvaluation->value < $evaluation->value) {
                        $bestEvaluation = $evaluation;
                }
            }

            if ($bestEvaluation != null) {
                $values[$criteria->code] = $bestEvaluation->normalizeWeighted();
            }
        }

        return $values;
    }
}