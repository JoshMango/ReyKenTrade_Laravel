<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    private Product $tire;

    private array $shipping = [
        'recipient' => 'Test Customer',
        'shipping_address' => '123 Sample Street, Manila',
        'phonenumber' => '09123456789',
        'payment_method' => 'Cash on Delivery',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->tire = Product::create([
            'productName' => 'Sample touring', 'brand' => 'Sample',
            'type' => 'Touring', 'size' => '205/55R16', 'productImage' => 'sample.png',
            'productPrice' => 4250.35, 'stock' => 4, 'published' => true,
        ]);
    }

    private function add(int $qty = 2)
    {
        return $this->post('/cart', ['quantity' => $qty, 'product_id' => $this->tire->getKey()]);
    }

    private function purchase(): Order
    {
        $this->add()->assertSessionHasNoErrors();
        $this->get('/checkout')->assertOk()->assertSee('8,500.70');
        $this->post('/orders', $this->shipping + ['total_amount' => 1, 'review' => session('reviewed')])->assertSessionHasNoErrors();
        $order = Order::sole();
        $this->assertSame('8500.70', $order->total_amount);
        $this->assertSame(2, $this->tire->refresh()->stock);
        $this->assertDatabaseCount('cartdata', 0);

        return $order;
    }

    public function test_browsing_saved_tires_and_archived_products(): void
    {
        foreach (['/', '/products', route('products.show', $this->tire), '/cart', '/login', '/register', '/forgot-password', '/faq', '/saved'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/products?search=TOURING&size=205%2F55R16&sort=low')->assertSee('Sample touring');
        $this->get('/products?max_price=4000')->assertDontSee('Sample touring');
        $this->post(route('saved.toggle', $this->tire))->assertRedirect();
        $this->get('/saved')->assertSee('Sample touring');
        $this->post(route('saved.toggle', $this->tire));
        $this->get('/saved')->assertDontSee('Sample touring');
        $this->tire->update(['published' => false]);
        $this->get(route('products.show', $this->tire))->assertNotFound();
        $this->get('/products')->assertDontSee('Sample touring');
        $this->add()->assertNotFound();
    }

    public function test_home_collections_only_advertise_available_driving_styles(): void
    {
        $this->get('/')->assertOk()->assertSee('Sample touring')
            ->assertDontSee('Next collection');

        $this->tire->update(['type' => 'All-Terrain']);
        $url = route('products.index', ['type' => 'All-Terrain']);
        $this->get('/')->assertOk()->assertSee('Next collection')->assertSee($url);
        $this->get($url)->assertOk()->assertSee('Sample touring');

        $this->tire->update(['stock' => 0]);
        $this->get('/')->assertOk()->assertDontSee('Next collection')
            ->assertDontSee($url)->assertDontSee('Sample touring');
    }

    public function test_guest_basket_survives_registration_and_checkout_redirect(): void
    {
        $this->add();
        $this->get('/cart')->assertOk()->assertSee('8,500.70');
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/register', [
            'username' => 'testcustomer', 'fullname' => 'Test Customer', 'email' => 'customer@example.test',
            'password' => 'test-long-password', 'password_confirmation' => 'test-long-password', 'isadmin' => 1,
        ])->assertRedirect('/checkout');
        $this->assertFalse(User::sole()->isSeller());
        $this->assertDatabaseHas('cartdata', ['quantity' => 2]);
        $this->put(route('cart.update', $this->tire), ['quantity' => 4]);
        $this->get('/checkout')->assertOk()->assertSee('17,001.40');
        $this->delete(route('cart.destroy', $this->tire));
        $this->get('/checkout')->assertRedirect('/cart');
    }

    public function test_sign_in_merges_an_existing_cart_and_respects_stock(): void
    {
        $user = User::factory()->create();
        $user->cartItems()->create(['product_id' => $this->tire->getKey(), 'quantity' => 1]);
        $this->add();
        $this->post('/login', ['username' => $user->username, 'password' => 'password'])->assertRedirect('/');
        $this->assertDatabaseHas('cartdata', ['quantity' => 3]);
        $this->add()->assertSessionHasErrors('quantity');
        $this->put(route('cart.update', $this->tire), ['quantity' => 0])->assertSessionHasErrors('quantity');
        $this->post('/logout')->assertRedirect('/');
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_order_history_preserves_prices_and_names_and_prevents_duplicate_submissions(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer);
        $order = $this->purchase();
        $this->post('/orders', $this->shipping + ['review' => session('reviewed')])->assertRedirect('/cart');
        $this->assertDatabaseCount('orderdata', 1);
        $this->tire->update(['productPrice' => 400, 'productName' => 'Renamed', 'published' => false]);
        $this->get(route('order.confirmation', $order))->assertOk()->assertSee('Sample touring')->assertSee('4,250.35');
        $this->actingAs(User::factory()->create())->get(route('order.confirmation', $order))->assertNotFound();
        $this->actingAs(User::factory()->create(['isadmin' => true]));
        $this->get('/seller/orders')->assertOk()->assertSee('Sample touring');
        foreach (['Confirmed', 'Shipped', 'Delivered'] as $status) {
            $this->put(route('orders.updateStatus', $order), ['order_status' => $status])->assertSessionHasNoErrors();
            $this->assertSame($status, $order->refresh()->order_status);
        }
        $this->actingAs($customer)->get('/my-orders')->assertOk()->assertSee('Delivered')->assertSee('Sample touring');
    }

    public function test_seller_access_and_order_transitions(): void
    {
        $this->actingAs(User::factory()->create());
        $order = $this->purchase();
        $this->get('/seller')->assertForbidden();
        $this->get('/seller/orders')->assertForbidden();
        $this->post(route('products.visibility', $this->tire))->assertForbidden();
        $this->put(route('orders.updateStatus', $order), ['order_status' => 'Rejected'])->assertForbidden();
        $this->actingAs(User::factory()->create(['isadmin' => true]));
        $this->get('/checkout')->assertForbidden();
        $this->add()->assertForbidden();
        $this->put(route('orders.updateStatus', $order), ['order_status' => 'Delivered'])->assertSessionHasErrors('order_status');
        $this->put(route('orders.updateStatus', $order), ['order_status' => 'Rejected'])->assertRedirect();
        $this->put(route('orders.updateStatus', $order), ['order_status' => 'Rejected'])->assertSessionHasErrors('order_status');
        $this->assertSame(4, $this->tire->refresh()->stock);
    }

    public function test_repricing_or_insufficient_stock_requires_review(): void
    {
        $this->actingAs(User::factory()->create());
        $this->add();
        $this->get('/checkout');
        $this->tire->update(['productPrice' => 99]);
        $this->post('/orders', $this->shipping + ['review' => session('reviewed')])->assertRedirect('/cart');
        $this->get('/checkout');
        $this->tire->update(['stock' => 1]);
        $this->post('/orders', $this->shipping + ['review' => session('reviewed')])->assertRedirect('/cart');
        $this->assertDatabaseCount('orderdata', 0);
        $this->assertDatabaseCount('cartdata', 1);
    }

    public function test_payment_method_and_manual_reference_validation(): void
    {
        $this->actingAs(User::factory()->create());
        $this->add();
        $gcash = ['payment_method' => 'GCash'] + $this->shipping;
        config(['shop.gcash_number' => null]);
        $this->get('/checkout')->assertDontSee('GCash');
        $this->post('/orders', $gcash)->assertSessionHasErrors('payment_method');
        config(['shop.gcash_number' => 'test', 'shop.gcash_name' => 'test']);
        $this->get('/checkout')->assertSee('GCash');
        $this->post('/orders', $gcash)->assertSessionHasErrors('reference');
        $this->post('/orders', $gcash + ['reference' => '1234567890', 'review' => session('reviewed')])->assertRedirect(route('order.confirmation', Order::sole()));
        $this->assertDatabaseHas('orderdata', ['refNumber' => '1234567890']);
    }

    public function test_seller_can_create_edit_archive_and_republish_a_product(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['isadmin' => true]));
        foreach (['/seller', '/seller/products/new', route('seller.edit', $this->tire), '/seller/orders', route('products.show', $this->tire)] as $path) {
            $this->get($path)->assertOk();
        }
        $data = [
            'productName' => 'New tire', 'brand' => 'Sample', 'size' => '175/65R14',
            'productPrice' => '2170.75', 'productDesc' => 'Touring tire', 'stock' => 4, 'type' => 'Touring',
        ];
        $file = UploadedFile::fake()->createWithContent('test.png', file_get_contents(base_path('uploads/FRD16.png')));
        $this->post('/products', $data + ['productImage' => $file])->assertSessionHasNoErrors();
        $product = Product::where('productName', 'New tire')->sole();
        Storage::disk('public')->assertExists('uploads/'.$product->productImage);
        $this->put(route('products.update', $product), ['stock' => 2] + $data)->assertSessionHasNoErrors();
        $this->assertSame(2, $product->refresh()->stock);
        $this->post(route('products.visibility', $product));
        $this->get(route('products.show', $product))->assertNotFound();
        $this->post(route('products.visibility', $product));
        $this->get(route('products.show', $product))->assertOk();
    }

    public function test_account_defaults_and_stale_checkout_tabs(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/account')->assertOk();
        $this->put('/account', ['fullname' => 'Test Recipient', 'mobile' => '09123456789', 'delivery_address' => 'Sample city address'])->assertSessionHasNoErrors();
        $this->add();
        $this->get('/checkout')->assertSee('Test Recipient')->assertSee('Sample city address');
        $firstReview = session('reviewed');
        $this->put(route('cart.update', $this->tire), ['quantity' => 1]);
        $this->get('/checkout');
        $this->post('/orders', $this->shipping + ['review' => $firstReview])->assertRedirect('/cart');
        $this->assertDatabaseCount('orderdata', 0);
        $this->put('/account/password', ['current_password' => 'password', 'password' => 'test-password', 'password_confirmation' => 'test-password'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('test-password', $user->fresh()->password));
    }

    public function test_password_recovery(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email]);
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->get('/reset-password/'.$notification->token)->assertOk();
            $this->post('/reset-password', [
                'email' => $user->email, 'token' => $notification->token,
                'password' => 'new-test-password', 'password_confirmation' => 'new-test-password',
            ])->assertRedirect('/login');

            return Hash::check('new-test-password',$user->refresh()->password);
        });
    }
}
