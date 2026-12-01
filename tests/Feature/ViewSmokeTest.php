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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewSmokeTest extends TestCase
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

    public function test_key_pages_render_without_error(): void
    {
        $user = $this->admin();

        $design = Design::create(['name' => 'Test Dress', 'cost_per_item' => 100, 'status' => 'active']);
        $fabric = Material::create([
            'name' => 'Fabric', 'unit' => 'meter', 'unit_cost' => 10,
            'stock_quantity' => 10, 'reorder_level' => 2, 'status' => 'active',
        ]);
        $design->materials()->attach($fabric->id, ['quantity_required' => 2]);
        $design->variants()->create(['size' => 'M', 'color' => 'Red', 'quantity' => 5, 'reorder_level' => 1]);

        $batch = ProductionBatch::create([
            'design_id' => $design->id,
            'planned_quantity' => 3,
            'start_date' => now()->toDateString(),
            'status' => ProductionStatus::Planned,
        ]);
        $batch->items()->create(['size' => 'M', 'color' => 'Red', 'quantity' => 3]);

        $customer = Customer::create(['name' => 'Jane', 'phone' => '0771234567', 'address' => 'Colombo']);
        $order = Order::create(['customer_id' => $customer->id, 'status' => OrderStatus::Pending]);
        $order->items()->create([
            'design_id' => $design->id,
            'design_variant_id' => $design->variants->first()->id,
            'size' => 'M', 'color' => 'Red', 'unit_price' => 1000, 'quantity' => 1, 'line_total' => 1000,
        ]);

        $this->actingAs($user);

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('designs.index'))->assertOk();
        $this->get(route('designs.show', $design))->assertOk();
        $this->get(route('designs.create'))->assertOk();
        $this->get(route('materials.index'))->assertOk();
        $this->get(route('materials.create'))->assertOk();
        $this->get(route('materials.edit', $fabric))->assertOk();
        $this->get(route('orders.show', $order))->assertOk();
        $this->get(route('returns.create', $order))->assertOk();
        $this->get(route('returns.index'))->assertOk();
        $this->get(route('production-batches.index'))->assertOk();
        $this->get(route('production-batches.show', $batch))->assertOk();
        $this->get(route('orders.index'))->assertOk();
        $this->get(route('orders.create'))->assertOk();
        $this->get(route('reports.index'))->assertOk();
        $this->get(route('reports.show', $design))->assertOk();
        $this->get(route('reports.summary'))->assertOk();
        $this->get(route('reports.pdf', $design))->assertOk();
        $this->get(route('reports.summary.export'))->assertOk();
    }
}
