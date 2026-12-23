<?php

namespace App\Services;

class ReportGenerator
{
    public function generate(array $marks): array
    {
        $validMarks = array_filter($marks, function ($mark) {
            return is_numeric($mark)
                && $mark >= 0
                && $mark <= 100;
        });

        if (count($validMarks) !== count($marks)) {
            throw new \InvalidArgumentException(
                'Marks must be numbers between 0 and 100.'
            );
        }

        if (count($validMarks) === 0) {
            return [
                'total' => 0,
                'average' => 0,
                'grade' => 'N/A',
                'subjects' => [],
            ];
        }

        $total = array_sum($validMarks);
        $average = $total / count($validMarks);

        return [
            'total' => $total,
            'average' => round($average, 2),
            'grade' => $this->grade($average),
            'subjects' => $validMarks,
        ];
    }

    private function grade(float $average): string
    {
        if ($average >= 80) return 'A';
        if ($average >= 70) return 'B';
        if ($average >= 60) return 'C';
        if ($average >= 50) return 'D';
        if ($average >= 40) return 'E';

        return 'F';
    }
}
