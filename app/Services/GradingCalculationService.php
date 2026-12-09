<?php

namespace App\Services;

class GradingCalculationService
{
    public function calculateRubricTotal(float $srsMarks, float $mvcMarks, float $vivaMarks): float
    {
        return round($srsMarks + $mvcMarks + $vivaMarks, 2);
    }
}
