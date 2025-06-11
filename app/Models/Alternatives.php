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

    public static function getNormalizedWeightedDecisionMatrix(?array $weight_override = null)
    {
        $decisionMatrix = [
            'A0' => Criteria::getOptimalRow($weight_override) // Optimal value untuk setiap kriteria
        ];
        $alternatives = Alternatives::all();

        foreach ($alternatives as $alternative) {
            $evaluations = $alternative->evaluations()->get();
            $normalizedEvaluations = [];

            foreach ($evaluations as $evaluation) {
                $evaluationCriteria = $evaluation->criteria()->first();

                if ($weight_override != null && isset($weight_override[$evaluationCriteria->code])) {
                    $evaluationResult = $evaluation->normalizeWeighted($weight_override[$evaluationCriteria->code]);
                } else {
                    $evaluationResult = $evaluation->normalizeWeighted();
                }

                $normalizedEvaluations[$evaluationCriteria->code] = $evaluationResult;
            }

            $decisionMatrix[$alternative->code] = $normalizedEvaluations;
        }

        return $decisionMatrix;
    }
}