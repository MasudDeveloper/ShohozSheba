<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoreFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_shopkeeper_cannot_place_auto_maker_order_with_insufficient_balance(): void
    {
        $shopkeeper = User::factory()->create([
            'role' => 'shopkeeper',
            'balance' => 1.00,
            'status' => 'active',
        ]);

        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'test-cat'],
            ['name' => 'Test Cat', 'icon' => 'star', 'order_position' => 1]
        );

        Service::updateOrCreate(
            ['slug' => 'tin_certificate'],
            [
                'category_id' => $category->id,
                'name' => 'e-TIN Certificate',
                'type' => 'auto',
                'regular_price' => 15.00,
                'vip_price' => 12.00,
                'is_active' => true,
            ]
        );

        $response = $this->actingAs($shopkeeper)->postJson(route('maker.save_debit'), [
            'document_type' => 'tin',
            'service_slug' => 'tin_certificate',
            'identifier_no' => '123456789012',
            'person_name' => 'Test Person',
            'data' => ['tinNo' => '123456789012'],
        ]);

        $response->assertStatus(402)
            ->assertJson(['success' => false]);
    }

    public function test_shopkeeper_can_save_and_print_remaining_makers_with_balance(): void
    {
        $shopkeeper = User::factory()->create([
            'role' => 'shopkeeper',
            'balance' => 200.00,
            'status' => 'active',
        ]);

        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'test-cat'],
            ['name' => 'Test Cat', 'icon' => 'star', 'order_position' => 1]
        );

        $makers = [
            ['birth_v2', 'birth_reg_v2'],
            ['marksheet', 'marksheet_maker'],
            ['tin', 'tin_certificate'],
            ['vaccine', 'vaccine_card'],
        ];

        foreach ($makers as [$docType, $slug]) {
            Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => strtoupper($docType),
                    'type' => 'auto',
                    'regular_price' => 10.00,
                    'vip_price' => 8.00,
                    'is_active' => true,
                ]
            );

            $res = $this->actingAs($shopkeeper)->postJson(route('maker.save_debit'), [
                'document_type' => $docType,
                'service_slug' => $slug,
                'identifier_no' => 'ID-' . $docType,
                'person_name' => 'Tester',
                'data' => ['name' => 'Tester'],
            ]);

            $res->assertStatus(200)->assertJson(['success' => true]);
            $printUrl = $res->json('redirect_url');
            $this->actingAs($shopkeeper)->get($printUrl)->assertStatus(200);
        }

        $this->assertEquals(160.00, (float) $shopkeeper->fresh()->balance);
    }

    public function test_admin_can_create_delete_order_and_receive_delayed_message(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin', 'status' => 'active']);
        $shopkeeper = User::factory()->create(['role' => 'shopkeeper', 'balance' => 100.00, 'status' => 'active']);

        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'test-cat'],
            ['name' => 'Test Cat', 'icon' => 'star', 'order_position' => 1]
        );

        $service = Service::create([
            'category_id' => $category->id,
            'name' => 'Test Manual Service',
            'slug' => 'test_manual_' . uniqid(),
            'type' => 'manual',
            'regular_price' => 25.00,
            'vip_price' => 20.00,
            'estimated_minutes' => 20,
            'is_active' => true,
        ]);

        // Admin creates order for shopkeeper with balance deduction
        $createRes = $this->actingAs($admin)->post(route('admin.orders.store'), [
            'user_id' => $shopkeeper->id,
            'service_id' => $service->id,
            'price' => 25.00,
            'estimated_minutes' => 20,
            'status' => 'pending',
            'details' => 'Admin created test task',
            'deduct_balance' => '1',
        ]);

        $createRes->assertRedirect();
        $order = Order::where('user_id', $shopkeeper->id)->where('service_id', $service->id)->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals(75.00, (float) $shopkeeper->fresh()->balance);

        // Before expected_delivery_at, shopkeeper cannot send message
        $earlyMsg = $this->actingAs($shopkeeper)->post(route('orders.message', $order->id), [
            'message' => 'Too early!',
        ]);
        $earlyMsg->assertSessionHas('error');

        // Expire deadline and send message
        $order->update(['expected_delivery_at' => now()->subMinute()]);
        $okMsg = $this->actingAs($shopkeeper)->post(route('orders.message', $order->id), [
            'message' => 'Time is up, please check!',
        ]);
        $okMsg->assertSessionHas('success');

        // Admin replies and then deletes order
        $replyRes = $this->actingAs($admin)->post(route('admin.orders.message', $order->id), [
            'message' => 'Working on it now.',
        ]);
        $replyRes->assertSessionHas('success');

        $delRes = $this->actingAs($admin)->delete(route('admin.orders.destroy', $order->id));
        $delRes->assertSessionHas('success');
        $this->assertNull(Order::find($order->id));
    }

    public function test_admin_settings_update_reflects_on_wallet_page(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin', 'status' => 'active']);
        $shopkeeper = User::factory()->create(['role' => 'shopkeeper', 'status' => 'active']);

        $res = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'bkash_number' => '01999888777',
            'nagad_number' => '01888777666',
            'rocket_number' => '01777666555',
            'support_whatsapp' => '01666555444',
            'support_telegram' => 'TestSupportTG',
            'recharge_note' => 'Updated note',
        ]);

        $res->assertSessionHas('success');
        $this->assertEquals('01999888777', Setting::getValue('bkash_number'));

        $walletRes = $this->actingAs($shopkeeper)->get(route('wallet.index'));
        $walletRes->assertStatus(200);
        $walletRes->assertSee('01999888777');
        $walletRes->assertSee('01888777666');
        $walletRes->assertSee('01777666555');
    }
}
