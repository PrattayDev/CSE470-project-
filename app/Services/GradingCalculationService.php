<?php

namespace App\Services;

class GradingCalculationService
{
    public function calculateRubricTotal(float $srsMarks, float $mvcMarks, float $vivaMarks): float
    {
        $srs = min(2.00, max(0.00, $srsMarks));
        $mvc = min(3.00, max(0.00, $mvcMarks));
        $viva = min(10.00, max(0.00, $vivaMarks));

        return round($srs + $mvc + $viva, 2);
    }
}
