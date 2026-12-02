<?php

namespace Tests\Feature;

use App\Models\Part;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_purchase_and_usage_balance(): void
    {
        $part = Part::create(['name' => 'Test Filter', 'cost_price_kobo' => 100, 'selling_price_kobo' => 200, 'quantity' => 10, 'reorder_level' => 3]);
        $service = app(InventoryService::class);
        $service->move($part, 'Purchase', 5, [], null);
        $this->assertSame(15, $part->fresh()->quantity);
        $service->move($part, 'Usage', 4, [], null);
        $this->assertSame(11, $part->fresh()->quantity);
        $this->assertSame(2, \App\Models\InventoryMovement::count());
    }

    public function test_insufficient_stock_blocked(): void
    {
        $part = Part::create(['name' => 'Rare Part', 'cost_price_kobo' => 100, 'selling_price_kobo' => 200, 'quantity' => 2, 'reorder_level' => 1]);
        $this->expectException(\DomainException::class);
        app(InventoryService::class)->move($part, 'Usage', 5, [], null);
    }

    public function test_low_stock_detection(): void
    {
        $part = Part::create(['name' => 'Low Part', 'cost_price_kobo' => 100, 'selling_price_kobo' => 200, 'quantity' => 2, 'reorder_level' => 5]);
        $this->assertTrue(app(InventoryService::class)->needsReorder($part));
    }
}
