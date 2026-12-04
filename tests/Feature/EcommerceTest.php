<?php

namespace Tests\Feature;

use App\Jobs\MarketplaceJob;
use App\Jobs\ProductJob;
use App\Mail\CustomerRegisterMail;
use App\Mail\OrderMail;
use App\Models\Category;
use App\Models\City;
use App\Models\Customer;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class EcommerceTest extends TestCase
{
    use RefreshDatabase;

    private Customer $customer;

    private Product $product;

    private District $district;

    protected function setUp(): void
    {
        parent::setUp();
        $province = Province::create(['name' => 'DKI Jakarta']);
        $city = City::create(['province_id' => $province->id, 'name' => 'Jakarta Selatan', 'type' => 'Kota', 'postal_code' => '12000']);
        $this->district = District::create(['province_id' => $province->id, 'city_id' => $city->id, 'name' => 'Tebet']);
        $category = Category::create(['name' => 'Tas', 'slug' => 'tas']);
        $this->product = Product::create(['category_id' => $category->id, 'name' => 'Tas Kanvas', 'slug' => 'tas-kanvas', 'description' => 'Tas harian', 'price' => 125000, 'weight' => 350, 'status' => true]);
        $this->customer = Customer::create(['name' => 'Pelanggan', 'email' => 'buyer@example.com', 'password' => 'PasswordTest123!', 'status' => true]);
    }

    public function test_catalog_and_all_public_forms_render(): void
    {
        foreach (['/', '/product', '/category/tas', '/product/tas-kanvas', '/cart', '/login', '/member/login', '/member/register', '/password/reset', '/member/password/reset'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/?q=TidakAda')->assertDontSee('Tas Kanvas');
        $this->product->update(['status' => false]);
        $this->get('/product/tas-kanvas')->assertNotFound();
    }

    public function test_guards_are_separate_and_customer_cannot_access_admin(): void
    {
        $this->get('/administrator/home')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/member/login');
        $this->actingAs($this->customer, 'customer')->get('/administrator/home')->assertRedirect('/login');
        $this->post('/member/logout')->assertRedirect('/');
        $this->assertGuest('customer');
    }

    public function test_registration_verification_login_and_password_reset(): void
    {
        Mail::fake();
        $this->post('/member/register', ['name' => 'Baru', 'email' => 'new@example.com', 'password' => 'NewPassword123!', 'password_confirmation' => 'NewPassword123!'])->assertRedirect('/member/login');
        $customer = Customer::where('email', 'new@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('NewPassword123!', $customer->password));
        Mail::assertSent(CustomerRegisterMail::class);
        $this->post('/member/login', ['email' => $customer->email, 'password' => 'NewPassword123!'])->assertSessionHasErrors('email');
        $this->get('/member/verify/'.$customer->id)->assertForbidden();
        $this->get(URL::temporarySignedRoute('customer.verify', now()->addHour(), ['customer' => $customer->id]))->assertRedirect('/member/login');
        $this->post('/member/login', ['email' => $customer->email, 'password' => 'NewPassword123!'])->assertRedirect('/member/dashboard');
        $this->assertAuthenticatedAs($customer, 'customer');
        $token = Password::broker('customers')->createToken($customer);
        $this->post('/member/password/reset', ['email' => $customer->email, 'token' => $token, 'password' => 'ChangedPassword123!', 'password_confirmation' => 'ChangedPassword123!'])->assertRedirect('/member/login');
        $this->assertTrue(Hash::check('ChangedPassword123!', $customer->fresh()->password));
    }

    public function test_cart_validates_quantities_and_checkout_reprices_on_server(): void
    {
        $this->post('/cart', ['product_id' => $this->product->id, 'qty' => -1])->assertSessionHasErrors('qty');
        $this->post('/cart', ['product_id' => $this->product->id, 'qty' => 2, 'price' => 1])->assertRedirect('/cart');
        $this->actingAs($this->customer, 'customer');
        $this->get('/checkout')->assertOk();
        $this->product->update(['price' => 130000]);
        $this->post('/checkout', [...$this->address(), 'subtotal' => 1, 'cost' => 0])->assertRedirect();
        $order = Order::sole();
        $this->assertSame(260000, $order->subtotal);
        $this->assertSame(15000, $order->cost);
        $this->assertSame(130000, $order->details->sole()->price);
        $this->assertSame([], session('cart', []));
        $this->post('/checkout', $this->address())->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_checkout_rejects_unavailable_products_and_invalid_region_hierarchy(): void
    {
        $this->actingAs($this->customer, 'customer')->withSession(['cart' => [$this->product->id => 1]]);
        $this->product->update(['status' => false]);
        $this->post('/checkout', $this->address())->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $other = Province::create(['name' => 'Bali']);
        $this->post('/checkout', [...$this->address(), 'province_id' => $other->id])->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customer_order_is_private_and_invoice_is_a_real_pdf(): void
    {
        $order = $this->checkout();
        $this->get('/checkout/'.$order->invoice)->assertOk();
        $this->get('/member/orders/'.$order->invoice)->assertOk();
        $response = $this->get('/member/orders/'.$order->invoice.'/pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $other = Customer::create(['name' => 'Lain', 'email' => 'other@example.com', 'password' => 'PasswordTest123!', 'status' => true]);
        $this->actingAs($other, 'customer');
        foreach (['/checkout/', '/member/orders/'] as $prefix) {
            $this->get($prefix.$order->invoice)->assertNotFound();
        }
        $this->get('/member/orders/'.$order->invoice.'/pdf')->assertNotFound();
        $this->post('/member/orders/'.$order->invoice.'/payment', $this->paymentData($order))->assertNotFound();
    }

    public function test_payment_shipping_completion_and_return_flow(): void
    {
        Mail::fake();
        Storage::fake('local');
        $order = $this->checkout();
        $this->post('/member/orders/'.$order->invoice.'/payment', $this->paymentData($order))->assertRedirect();
        $this->assertSame(1, $order->fresh()->status);
        Storage::disk('local')->assertExists($order->fresh()->payment->proof);
        $this->assertFalse(Storage::disk('public')->exists($order->fresh()->payment->proof));
        $admin = User::factory()->create();
        $this->actingAs($admin, 'web');
        $this->get('/administrator/orders/'.$order->invoice)->assertOk();
        $this->post('/administrator/orders/'.$order->invoice.'/shipping', ['tracking_number' => 'RESI-001'])->assertUnprocessable();
        $this->post('/administrator/orders/'.$order->invoice.'/payment')->assertRedirect();
        $this->post('/administrator/orders/'.$order->invoice.'/shipping', ['tracking_number' => 'RESI-001'])->assertRedirect();
        Mail::assertQueued(OrderMail::class);
        $this->assertSame(3, $order->fresh()->status);
        $this->actingAs($this->customer, 'customer');
        $this->post('/member/orders/'.$order->invoice.'/accept')->assertRedirect();
        $this->assertSame(4, $order->fresh()->status);
        $this->put('/member/orders/'.$order->invoice.'/return', ['reason' => 'Produk rusak', 'refund_transfer' => 'Bank Demo 123', 'photo' => UploadedFile::fake()->image('return.jpg')])->assertRedirect();
        $this->actingAs($admin, 'web')->post('/administrator/orders/'.$order->invoice.'/return', ['status' => 1])->assertRedirect();
        $this->assertSame(5, $order->fresh()->status);
        $this->post('/administrator/orders/'.$order->invoice.'/return', ['status' => 2])->assertUnprocessable();
    }

    public function test_admin_can_manage_catalog_and_render_reports(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $this->post('/administrator/category', ['name' => 'Buku'])->assertRedirect();
        $category = Category::where('name', 'Buku')->sole();
        $this->post('/administrator/product', ['name' => 'Notebook', 'category_id' => $category->id, 'description' => 'Buku tulis', 'price' => 35000, 'weight' => 100, 'status' => 1])->assertRedirect('/administrator/product');
        $product = Product::where('name', 'Notebook')->sole();
        foreach (['/administrator/home', '/administrator/category', '/administrator/category/'.$category->id.'/edit', '/administrator/product', '/administrator/product/create', '/administrator/product/'.$product->id.'/edit', '/administrator/product/bulk', '/administrator/orders', '/administrator/reports/order', '/administrator/reports/return'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/administrator/reports/order?pdf=1')->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->delete('/administrator/category/'.$category->id)->assertSessionHasErrors('category');
        $this->delete('/administrator/product/'.$product->id)->assertRedirect();
        $this->delete('/administrator/category/'.$category->id)->assertRedirect();
    }

    public function test_xlsx_upload_runs_through_queue_job_and_is_repeatable(): void
    {
        Storage::fake('local');
        Queue::fake();
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray([['name', 'description', 'price', 'weight'], ['Produk Impor', 'Deskripsi impor', 50000, 200]]);
        $temp = tempnam(sys_get_temp_dir(), 'product-import');
        (new Xlsx($spreadsheet))->save($temp);
        $this->actingAs(User::factory()->create(), 'web')->post('/administrator/product/bulk', ['category_id' => $this->product->category_id, 'file' => new UploadedFile($temp, 'products.xlsx', null, null, true)])->assertRedirect();
        $job = Queue::pushed(ProductJob::class)->sole();
        $copy = Storage::disk('local')->get($job->path);
        $job->handle();
        Storage::disk('local')->put($job->path, $copy);
        $job->handle();
        $this->assertSame(1, Product::where('name', 'Produk Impor')->count());
        Storage::disk('local')->assertMissing($job->path);
        @unlink($temp);
    }

    public function test_marketplace_adapter_uses_configured_api_and_validates_rows(): void
    {
        config(['services.marketplace.url' => 'https://marketplace.example.test/products', 'services.marketplace.token' => 'test-token']);
        Http::fake(['marketplace.example.test/*' => Http::response(['data' => [['name' => 'API Product', 'description' => 'From API', 'price' => 40000, 'weight' => 200]]])]);
        (new MarketplaceJob($this->product->category_id, 'demo'))->handle();
        $this->assertDatabaseHas('products', ['name' => 'API Product', 'price' => 40000]);
        Http::assertSent(fn ($request) => $request['username'] === 'demo' && $request->hasHeader('Authorization', 'Bearer test-token'));
    }

    public function test_profile_region_api_and_affiliate_pages(): void
    {
        $this->get('/api/provinces')->assertOk()->assertJsonFragment(['name' => 'DKI Jakarta']);
        $this->get('/api/cities?province_id='.$this->district->province_id)->assertOk();
        $this->get('/api/districts?city_id='.$this->district->city_id)->assertOk();
        $this->get('/product/ref/'.$this->customer->id.'/'.$this->product->id)->assertRedirect('/product/tas-kanvas');
        $this->assertSame($this->customer->id, session('affiliate'));
        $this->actingAs($this->customer, 'customer');
        foreach (['/member/dashboard', '/member/setting', '/member/afiliasi'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->post('/member/setting', ['name' => 'Nama Baru', 'password' => ''])->assertRedirect();
        $this->assertSame('Nama Baru', $this->customer->fresh()->name);
    }

    private function checkout(): Order
    {
        $this->actingAs($this->customer, 'customer')->withSession(['cart' => [$this->product->id => 1]])
            ->post('/checkout', $this->address())->assertRedirect();

        return Order::latest('id')->firstOrFail();
    }

    private function address(): array
    {
        return ['customer_phone' => '081234567890', 'customer_address' => 'Jl. Demo 1', 'province_id' => $this->district->province_id, 'city_id' => $this->district->city_id, 'district_id' => $this->district->id];
    }

    private function paymentData(Order $order): array
    {
        return ['name' => 'Pelanggan', 'transfer_to' => 'Bank Demo', 'transfer_date' => now()->toDateString(), 'amount' => $order->total, 'proof' => UploadedFile::fake()->image('proof.jpg')];
    }
}
