<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\ProductionStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Design;
use App\Models\Material;
use App\Models\Order;
use App\Models\ProductionBatch;
use App\Models\User;
use App\Services\ProductionCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Admin,
        ]);
    }

    /** @return array{0: Design, 1: Material} */
    private function designWithBom(): array
    {
        $design = Design::create([
            'name' => 'Test Dress',
            'cost_per_item' => 100,
            'status' => 'active',
        ]);

        $fabric = Material::create([
            'name' => 'Fabric', 'unit' => 'meter', 'unit_cost' => 10,
            'stock_quantity' => 10, 'reorder_level' => 2, 'status' => 'active',
        ]);

        $design->materials()->attach($fabric->id, ['quantity_required' => 2]);

        $design->variants()->create(['size' => 'M', 'color' => 'Red', 'quantity' => 5, 'reorder_level' => 1]);

        return [$design->fresh(['materials', 'variants']), $fabric];
    }

    private function orderFor(Design $design, int $quantity): Order
    {
        $variant = $design->variants->first();

        $customer = Customer::create(['name' => 'Jane', 'phone' => '0771234567', 'address' => 'Colombo']);

        $order = Order::create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pending,
        ]);

        $order->items()->create([
            'design_id' => $design->id,
            'design_variant_id' => $variant->id,
            'size' => $variant->size,
            'color' => $variant->color,
            'unit_price' => 1000,
            'quantity' => $quantity,
            'line_total' => 1000 * $quantity,
        ]);

        // Simulate the finished-goods deduction that OrderService performs at creation time.
        $variant->decrement('quantity', $quantity);

        return $order->fresh(['items.variant']);
    }

    public function test_cancelling_an_order_restores_finished_goods_stock(): void
    {
        $user = $this->admin();
        [$design] = $this->designWithBom();
        $order = $this->orderFor($design, 3);
        $variant = $design->variants->first();

        $this->assertSame(2, $variant->fresh()->quantity);

        $this->actingAs($user)
            ->put(route('orders.status', $order), ['status' => 'cancelled'])
            ->assertRedirect();

        $this->assertSame(5, $variant->fresh()->quantity);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
    }

    public function test_returning_an_order_restores_stock_and_records_return_quantity(): void
    {
        $user = $this->admin();
        [$design] = $this->designWithBom();
        $order = $this->orderFor($design, 2);
        $variant = $design->variants->first();

        $this->assertSame(3, $variant->fresh()->quantity);

        $this->actingAs($user)
            ->post(route('returns.store', $order), ['reason' => 'Wrong size'])
            ->assertRedirect();

        $this->assertSame(5, $variant->fresh()->quantity);
        $order->refresh();
        $this->assertSame(OrderStatus::Returned, $order->status);
        $this->assertSame(2, $order->orderReturn->quantity);
    }

    public function test_completing_a_production_batch_consumes_raw_materials_and_updates_finished_stock(): void
    {
        $user = $this->admin();
        [$design, $fabric] = $this->designWithBom();

        $batch = ProductionBatch::create([
            'design_id' => $design->id,
            'planned_quantity' => 3,
            'start_date' => now()->toDateString(),
            'status' => ProductionStatus::Planned,
        ]);

        $this->actingAs($user)->post(route('production-batches.items.store', $batch), [
            'size' => 'M', 'color' => 'Red', 'quantity' => 3,
        ])->assertRedirect();

        $this->actingAs($user)
            ->post(route('production-batches.complete', $batch))
            ->assertRedirect(route('production-batches.show', $batch));

        // Fabric: 10 available - (3 dresses * 2m required) = 4m left.
        $this->assertSame('4.00', $fabric->fresh()->stock_quantity);
        // Finished stock: 5 existing + 3 produced = 8.
        $this->assertSame(8, $design->variants->first()->fresh()->quantity);
        $this->assertSame(ProductionStatus::Completed, $batch->fresh()->status);
    }

    public function test_completing_a_production_batch_is_blocked_when_raw_materials_are_insufficient(): void
    {
        $user = $this->admin();
        [$design, $fabric] = $this->designWithBom();

        $batch = ProductionBatch::create([
            'design_id' => $design->id,
            'planned_quantity' => 10,
            'start_date' => now()->toDateString(),
            'status' => ProductionStatus::Planned,
        ]);

        // 10 dresses * 2m fabric = 20m required, only 10m available.
        $this->actingAs($user)->post(route('production-batches.items.store', $batch), [
            'size' => 'M', 'color' => 'Red', 'quantity' => 10,
        ])->assertRedirect();

        $this->actingAs($user)
            ->post(route('production-batches.complete', $batch))
            ->assertSessionHas('error');

        $this->assertSame('10.00', $fabric->fresh()->stock_quantity);
        $this->assertSame(5, $design->variants->first()->fresh()->quantity);
        $this->assertSame(ProductionStatus::InProgress, $batch->fresh()->status);
    }

    public function test_production_calculator_identifies_the_limiting_material(): void
    {
        [$design, $fabric] = $this->designWithBom();

        $zipper = Material::create([
            'name' => 'Zipper', 'unit' => 'piece', 'unit_cost' => 5,
            'stock_quantity' => 3, 'reorder_level' => 1, 'status' => 'active',
        ]);
        $design->materials()->attach($zipper->id, ['quantity_required' => 1]);

        $calculator = app(ProductionCalculator::class);

        // Fabric allows floor(10/2)=5, Zipper allows floor(3/1)=3 -> zipper is limiting.
        $this->assertSame(3, $calculator->maxProducible($design->fresh('materials')));

        $limiting = $calculator->limitingMaterial($design->fresh('materials'));
        $this->assertSame('Zipper', $limiting['material']->name);
    }
}
