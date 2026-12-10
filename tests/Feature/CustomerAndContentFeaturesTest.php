<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerAndContentFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_articles_and_only_published_articles_are_public(): void
    {
        $this->post(route('admin.articles.store'), [
            'title' => 'Cerita Batik',
            'excerpt' => 'Cerita pendek.',
            'body' => 'Isi artikel lengkap.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $this->post(route('admin.articles.store'), [
            'title' => 'Catatan Draft',
            'body' => 'Belum untuk publik.',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Cerita Batik')->firstOrFail();
        $this->get(route('index'))->assertSee('Cerita Batik')->assertDontSee('Catatan Draft');
        $this->get(route('articles.show', $article->slug))->assertOk()->assertSee('Isi artikel lengkap.');
        $this->get(route('articles.show', 'catatan-draft'))->assertNotFound();

        $this->put(route('admin.articles.update', $article), [
            'title' => 'Cerita Batik Diperbarui',
            'body' => 'Konten terbaru.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));
        $this->assertSame('cerita-batik-diperbarui', $article->fresh()->slug);

        $this->delete(route('admin.articles.destroy', $article))->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_active_banners_can_be_managed_and_render_in_storefront(): void
    {
        Storage::fake('public');
        $this->post(route('admin.banners.store'), [
            'title' => 'Koleksi Batik Baru',
            'eyebrow' => 'RILIS TERBARU',
            'description' => 'Lihat koleksi terbaru.',
            'cta_label' => 'Belanja sekarang',
            'link_url' => '#katalog-produk',
            'sort_order' => 1,
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('banner.jpg'),
        ])->assertRedirect(route('admin.banners.index'));

        $banner = Banner::firstOrFail();
        Storage::disk('public')->assertExists($banner->image_path);
        $this->get(route('index'))->assertOk()->assertSee('Koleksi Batik Baru')->assertSee('RILIS TERBARU');

        $this->put(route('admin.banners.update', $banner), [
            'title' => 'Promo Baru',
            'sort_order' => 0,
            'is_active' => 0,
        ])->assertRedirect(route('admin.banners.index'));
        $this->assertFalse($banner->fresh()->is_active);
        $this->get(route('index'))->assertDontSee('Promo Baru');

        $this->delete(route('admin.banners.destroy', $banner))->assertRedirect(route('admin.banners.index'));
        $this->assertDatabaseMissing('banners', ['id' => $banner->id]);
    }

    public function test_customer_can_track_their_order_and_admin_can_update_status_without_manual_tracking_input(): void
    {
        $customer = $this->customer();
        $otherCustomer = $this->customer(['email' => 'other@example.test']);
        $order = $this->order($customer);
        $otherOrder = $this->order($otherCustomer, ['order_number' => 'ORD-OTHER']);

        $this->actingAs($customer, 'customer')
            ->put(route('customer.profile.update'), [
                'first_name' => 'Maya Baru',
                'last_name' => 'Putri',
                'phone_number' => '081234567890',
                'address' => 'Jalan Batik 12, Yogyakarta',
                'gender' => 'female',
            ])->assertRedirect();
        $this->assertSame('Jalan Batik 12, Yogyakarta', $customer->fresh()->address);

        $this->actingAs($customer, 'customer')
            ->get(route('customer.orders.show', $order))
            ->assertOk()->assertSee($order->order_number);
        $this->get(route('customer.orders.show', $otherOrder))->assertNotFound();

        $admin = User::factory()->create();
        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertDontSee('name="tracking_number"', false);
        $this->put(route('admin.orders.update', $order), ['status' => 'shipped'])->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipped',
            'tracking_number' => null,
        ]);
        $this->actingAs($customer, 'customer')
            ->get(route('customer.orders.show', $order))
            ->assertSee($order->order_number);

        $this->get(route('admin.customers.index'))->assertOk()->assertSee($customer->email);
        $this->get(route('admin.customers.show', $customer))
            ->assertOk()->assertSee($order->order_number)->assertDontSee('ORD-OTHER');
    }

    public function test_customer_feedback_requires_admin_approval_before_public_display(): void
    {
        $customer = $this->customer();
        $this->actingAs($customer, 'customer')
            ->post(route('customer.testimonials.store'), [
                'rating' => 5,
                'message' => 'Kualitas batiknya sangat bagus.',
            ])->assertRedirect(route('customer.profile'));

        $testimonial = Testimonial::firstOrFail();
        $this->get(route('index'))->assertDontSee('Kualitas batiknya sangat bagus.');
        $this->put(route('admin.testimonials.update', $testimonial), ['is_approved' => 1])->assertRedirect();
        $this->get(route('index'))->assertSee('Kualitas batiknya sangat bagus.');
        $this->delete(route('admin.testimonials.destroy', $testimonial))->assertRedirect();
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    private function customer(array $overrides = []): Customer
    {
        return Customer::create(array_merge([
            'first_name' => 'Maya',
            'last_name' => 'Putri',
            'email' => 'maya@example.test',
            'phone_number' => '081234567890',
            'gender' => 'female',
            'password' => 'password',
        ], $overrides));
    }

    private function order(Customer $customer, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'ORD-'.$customer->id,
            'customer_id' => $customer->id,
            'customer_name' => trim($customer->first_name.' '.$customer->last_name),
            'customer_email' => $customer->email,
            'status' => 'pending',
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total_amount' => 100000,
        ], $overrides));
    }
}
