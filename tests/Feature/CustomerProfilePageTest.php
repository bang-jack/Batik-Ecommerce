<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerProfilePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_profile_is_a_standalone_page_linked_from_the_storefront(): void
    {
        $customer = Customer::create([
            'first_name' => 'Maya',
            'last_name' => 'Putri',
            'email' => 'maya@example.test',
            'phone_number' => '081234567890',
            'gender' => 'female',
            'password' => 'password',
        ]);

        $this->actingAs($customer, 'customer')
            ->get(route('index'))
            ->assertOk()
            ->assertSee(route('customer.profile'), false)
            ->assertSee('Maya Putri')
            ->assertDontSee('PROFIL PELANGGAN');

        $this->get(route('customer.profile'))
            ->assertOk()
            ->assertSee('Profil saya')
            ->assertSee('Simpan perubahan')
            ->assertDontSee('Bagikan pengalaman belanjamu');
    }
}
