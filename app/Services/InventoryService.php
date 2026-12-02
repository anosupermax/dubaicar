<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\InventoryMovement;
use App\Models\Part;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function move(Part $part, string $type, int $qty, array $meta = [], $user = null): InventoryMovement
    {
        if ($qty <= 0) throw new \DomainException('Quantity must be greater than zero.');
        return DB::transaction(function () use ($part, $type, $qty, $meta, $user) {
            $before = (int) $part->quantity;
            $delta = in_array($type, ['Purchase', 'Return', 'Adjustment-In', 'Transfer-In']) ? $qty : -$qty;
            // Damage/Transfer-Out/Usage/Adjustment-Out reduce stock
            if (in_array($type, ['Adjustment'])) {
                $delta = $qty; // caller passes signed qty via quantity_change
            }
            $after = $before + $delta;
            if ($after < 0) {
                throw new \DomainException("Insufficient stock for {$part->name}. Available: {$before}, requested: {$qty}. Movement blocked.");
            }
            $part->update(['quantity' => $after]);
            $movement = InventoryMovement::create([
                'part_id' => $part->id,
                'type' => $type,
                'quantity_change' => $delta,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'job_card_id' => $meta['job_card_id'] ?? null,
                'reference' => $meta['reference'] ?? null,
                'notes' => $meta['notes'] ?? null,
                'created_by' => $user?->id ?? auth()->id(),
            ]);
            $this->flagHighRisk($part, $type, $qty);
            return $movement;
        });
    }

    protected function flagHighRisk(Part $part, string $type, int $qty): void
    {
        $highRisk = ['AC Gas', 'Compressor', 'Benz Oil', 'Toyota Filter', 'Spare Tyre', 'Jack', 'Wheel Spanner', 'Scanner', 'AC Gas Machine'];
        foreach ($highRisk as $keyword) {
            if (stripos($part->name, $keyword) !== false && $qty >= 5 && in_array($type, ['Usage', 'Adjustment-Out', 'Damage'])) {
                AuditLog::record(auth()->user(), 'High-Risk Stock Movement', 'Part', $part->id, null, [
                    'part' => $part->name, 'type' => $type, 'qty' => $qty,
                ], 'Unusual movement of high-risk inventory flagged automatically.');
                break;
            }
        }
    }

    public function needsReorder(Part $part): bool
    {
        return $part->quantity <= $part->reorder_level;
    }
}
