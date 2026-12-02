<?php

namespace Tests\Feature;

use App\Services\FinancingService;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FinancingEligibilityTest extends TestCase
{
    public static function eligibilityProvider(): array
    {
        return [
            'Toyota 2014 eligible' => ['Toyota', 2014, true],
            'Toyota 2026 eligible' => ['Toyota', 2026, true],
            'Toyota 2013 not eligible' => ['Toyota', 2013, false],
            'Toyota 2027 not eligible' => ['Toyota', 2027, false],
            'Mercedes 2014 eligible' => ['Mercedes-Benz', 2014, true],
            'Mercedes 2026 eligible' => ['Mercedes-Benz', 2026, true],
            'BMW 2020 not eligible' => ['BMW', 2020, false],
            'Honda 2020 not eligible' => ['Honda', 2020, false],
        ];
    }

    #[DataProvider('eligibilityProvider')]
    public function test_eligibility_matrix(string $make, int $year, bool $expected): void
    {
        $this->assertSame($expected, app(FinancingService::class)->isEligible($make, $year));
    }

    public function test_60_40_split_integer_math(): void
    {
        $service = app(FinancingService::class);
        [$deposit, $balance, $monthly] = $service->split(100000000); // ₦1,000,000.00 in kobo
        $this->assertSame(60000000, $deposit);
        $this->assertSame(40000000, $balance);
        $this->assertCount(12, $monthly);
        $this->assertSame($balance, array_sum($monthly));
        // No floats: every value is int
        foreach ([$deposit, $balance, ...array_values($monthly)] as $v) {
            $this->assertIsInt($v);
        }
    }

    public function test_split_handles_remainder_without_loss(): void
    {
        $service = app(FinancingService::class);
        [$deposit, $balance, $monthly] = $service->split(100000001);
        $this->assertSame(100000001, $deposit + $balance);
        $this->assertSame($balance, array_sum($monthly));
    }
}
