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

    public static function getNormalizedWeightedDecisionMatrix()
    {
        $decisionMatrix = [
            'A0' => Criteria::getOptimalRow() // Optimal value untuk setiap kriteria
        ];
        $alternatives = Alternatives::all();

        foreach ($alternatives as $alternative) {
            $evaluations = $alternative->evaluations()->get();
            $normalizedEvaluations = [];

            foreach ($evaluations as $evaluation) {
                $evaluationCriteria = $evaluation->criteria()->first();
                $evaluationResult = $evaluation->normalizeWeighted();
                $normalizedEvaluations[$evaluationCriteria->code] = $evaluationResult;
            }

            $decisionMatrix[$alternative->code] = $normalizedEvaluations;
        }

        return $decisionMatrix;
    }
}