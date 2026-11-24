<?php

namespace Tests\Unit;

use App\Services\AssessmentScoringService;
use PHPUnit\Framework\TestCase;

class AssessmentScoringServiceTest extends TestCase
{
    public function test_neuropathy_bands(): void
    {
        $service = new AssessmentScoringService;

        $this->assertSame('Rendah', $service->score('gejala-neuropati', 2)['band']);
        $this->assertSame('Sedang', $service->score('gejala-neuropati', 5)['band']);
        $this->assertSame('Tinggi', $service->score('gejala-neuropati', 6)['band']);
    }

    public function test_foot_function_keeps_existing_gap_for_scores_three_and_four(): void
    {
        $service = new AssessmentScoringService;

        $this->assertSame('Buruk', $service->score('fungsi-kaki', 2)['band']);
        $this->assertSame('Baik', $service->score('fungsi-kaki', 4)['band']);
        $this->assertSame('Cukup', $service->score('fungsi-kaki', 6)['band']);
        $this->assertSame('Baik', $service->score('fungsi-kaki', 9)['band']);
    }
}
