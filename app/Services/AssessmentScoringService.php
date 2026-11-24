<?php

namespace App\Services;

use InvalidArgumentException;

class AssessmentScoringService
{
    /**
     * @return array{band: string, explanation: string}
     */
    public function score(string $slug, int $yesCount): array
    {
        return match ($slug) {
            'gejala-neuropati' => $this->neuropathy($yesCount),
            'fungsi-kaki' => $this->footFunction($yesCount),
            default => throw new InvalidArgumentException('Instrumen tidak dikenal.'),
        };
    }

    /**
     * @return array{band: string, explanation: string}
     */
    private function neuropathy(int $yesCount): array
    {
        if ($yesCount <= 2) {
            return [
                'band' => 'Rendah',
                'explanation' => 'Anda memiliki risiko rendah terhadap neuropati. Tetap pertahankan gaya hidup sehat.',
            ];
        }

        if ($yesCount <= 5) {
            return [
                'band' => 'Sedang',
                'explanation' => 'Anda memiliki risiko sedang terhadap neuropati. Disarankan untuk berkonsultasi dengan dokter untuk evaluasi lebih lanjut.',
            ];
        }

        return [
            'band' => 'Tinggi',
            'explanation' => 'Anda memiliki risiko tinggi terhadap neuropati. Sangat disarankan untuk segera berkonsultasi dengan dokter untuk diagnosis dan penanganan.',
        ];
    }

    /**
     * Bands follow the current Kinaku foot tool.
     * Scores 3 and 4 are not given their own band in that tool.
     *
     * @return array{band: string, explanation: string}
     */
    private function footFunction(int $yesCount): array
    {
        if ($yesCount <= 2) {
            return [
                'band' => 'Buruk',
                'explanation' => 'Konsultasikan ke tenaga kesehatan dan ikuti latihan rehabilitatif seperti program Kinaku.',
            ];
        }

        if ($yesCount >= 5 && $yesCount <= 7) {
            return [
                'band' => 'Cukup',
                'explanation' => 'Butuh peningkatan latihan dan pemantauan gejala.',
            ];
        }

        return [
            'band' => 'Baik',
            'explanation' => 'Pertahankan gaya hidup aktif dan lanjutkan latihan.',
        ];
    }
}
