<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Revenues;
use App\Models\Vehicle;
use App\Models\RevenueType;

class RevenuesTest extends TestCase
{
    public function test_can_create_revenue()
    {
        $vehicle = Vehicle::factory()->create();
        $revenueType = RevenueType::factory()->create();

        $revenue = Revenues::create([
            'vehicle_id' => $vehicle->id,
            'revenue_type_id' => $revenueType->id,
            'revenue_date' => now(),
            'amount' => 150.50,
            'description' => 'Frete SP-RJ',
            'payment_method' => 'pix',
        ]);

        $this->assertDatabaseHas('revenues', [
            'id' => $revenue->id,
            'amount' => 150.50,
        ]);
    }

    public function test_revenue_amount_must_be_positive()
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        
        Revenues::create([
            'amount' => -100,
        ]);
    }
}