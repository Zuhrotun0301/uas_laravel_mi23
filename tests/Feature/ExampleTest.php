<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        Category::factory()->create(['nama_kategori'=>'Test']);
        Product::factory()->create(['name'=>'Prod','description'=>'Desc']);
    }

    public function test_home_page_shows_products(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Prod');
    }

    public function test_about_page(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Tentang Pembuat');
    }

    public function test_register_and_login_flow(): void
    {
        $this->post('/register', ['name'=>'Foo','email'=>'foo@example.com','password'=>'secret','password_confirmation'=>'secret']);
        $this->assertAuthenticated();
        $this->post('/logout');
        $this->assertGuest();

        $response = $this->post('/login',['email'=>'foo@example.com','password'=>'secret']);
        $this->assertAuthenticated();
    }

    public function test_admin_requires_auth(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_category_crud(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->post('/categories', ['nama_kategori'=>'Newcat']);
        $this->assertDatabaseHas('categories',['nama_kategori'=>'Newcat']);
        $cat = Category::where('nama_kategori','Newcat')->first();
        $this->delete("/categories/{$cat->id}");
        $this->assertSoftDeleted('categories',['id'=>$cat->id]);
    }
}
