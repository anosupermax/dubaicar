<?php

namespace Tests\Feature;

use App\Models\JobCard;
use App\Services\ReturnJobService;
use Carbon\Carbon;
use Tests\TestCase;

class ReturnJobTest extends TestCase
{
    protected function makeJob(array $overrides = []): JobCard
    {
        $job = new JobCard($overrides);
        $job->delivered_at = $overrides['delivered_at'] ?? now();
        $job->created_at = now();
        return $job;
    }

    public function test_general_service_7_day_window(): void
    {
        $service = app(ReturnJobService::class);
        $job = $this->makeJob(['is_warranty_job' => false, 'delivered_at' => now()->subDays(5)]);
        $this->assertTrue($service->isWithinWindow($job));
        $late = $this->makeJob(['is_warranty_job' => false, 'delivered_at' => now()->subDays(9)]);
        $this->assertFalse($service->isWithinWindow($late));
    }

    public function test_ac_warranty_1_year_window(): void
    {
        $service = app(ReturnJobService::class);
        $job = $this->makeJob(['is_warranty_job' => true, 'delivered_at' => now()->subMonths(6)]);
        $this->assertTrue($service->isWithinWindow($job));
        $expired = $this->makeJob(['is_warranty_job' => true, 'delivered_at' => now()->subMonths(14)]);
        $this->assertFalse($service->isWithinWindow($expired));
    }

    public function test_who_pays_matrix(): void
    {
        $service = app(ReturnJobService::class);
        $this->assertStringContainsString('FREE', $service->whoPays('Workshop Fault'));
        $this->assertStringContainsString('Customer pays', $service->whoPays('Customer Fault'));
        $this->assertStringContainsString('new Job Card', $service->whoPays('New Fault'));
        $this->assertStringContainsString('supplier claim', $service->whoPays('Parts Failure'));
    }
}
