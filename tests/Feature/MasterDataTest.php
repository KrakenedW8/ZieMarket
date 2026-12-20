<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_crud_and_views(): void
    {
        $this->get('/categories')->assertOk()->assertSee('Categories');

        $this->post('/categories', [
            'name' => 'Minuman',
            'description' => 'Aneka minuman dingin dan hangat',
        ])->assertRedirect('/categories');

        $category = Category::firstOrFail();
        $this->assertSame('Minuman', $category->name);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Minuman']);

        $this->put("/categories/{$category->id}", [
            'name' => 'Minuman Segar',
            'description' => 'Updated desc',
        ])->assertRedirect('/categories');

        $this->assertSame('Minuman Segar', $category->fresh()->name);

        $this->deleteJson("/categories/{$category->id}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_members_crud_and_views(): void
    {
        $this->get('/members')->assertOk()->assertSee('Members');

        $this->post('/members', [
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'email' => 'budi@example.com',
            'address' => 'Jl. Merdeka No. 1',
            'points' => 25,
        ])->assertRedirect('/members');

        $member = Member::firstOrFail();
        $this->assertSame('MBR-0001', $member->member_code);
        $this->assertSame(25, $member->points);

        $this->getJson('/api/members')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Budi Santoso', 'member_code' => 'MBR-0001']);

        $this->put("/members/{$member->id}", [
            'member_code' => 'MBR-0001',
            'name' => 'Budi Updated',
            'phone' => '08123456780',
            'email' => 'budi2@example.com',
            'address' => 'Jl. Baru',
            'points' => 50,
        ])->assertRedirect('/members');

        $this->assertSame('Budi Updated', $member->fresh()->name);
        $this->assertSame(50, $member->fresh()->points);

        $this->deleteJson("/members/{$member->id}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_users_crud_and_views(): void
    {
        $this->get('/users')->assertOk()->assertSee('Users');

        $this->post('/users', [
            'name' => 'Kasir Satu',
            'email' => 'kasir1@example.com',
            'role' => 'kasir',
            'password' => 'secret123',
        ])->assertRedirect('/users');

        $user = User::firstOrFail();
        $this->assertSame('kasir', $user->role);

        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonFragment(['email' => 'kasir1@example.com', 'role' => 'kasir']);

        $this->put("/users/{$user->id}", [
            'name' => 'Admin Satu',
            'email' => 'kasir1@example.com',
            'role' => 'admin',
            'password' => '',
        ])->assertRedirect('/users');

        $this->assertSame('Admin Satu', $user->fresh()->name);
        $this->assertSame('admin', $user->fresh()->role);

        $this->deleteJson("/users/{$user->id}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_products_crud_and_views(): void
    {
        Storage::fake('public');

        $this->get('/products')->assertOk()->assertSee('Products');

        // Create without image and description (the previous failing case)
        $this->post('/products', [
            'name' => 'Air Mineral',
            'price' => 5000,
            'stock' => 20,
        ])->assertRedirect('/products');

        $product = Product::firstOrFail();
        $this->assertSame('Air Mineral', $product->name);
        $this->assertNull($product->image);
        $this->assertNull($product->description);

        // Create with image upload
        $file = UploadedFile::fake()->image('snack.jpg');
        $this->post('/products', [
            'name' => 'Keripik Kentang',
            'description' => 'Renyaaah',
            'price' => 12000,
            'stock' => 15,
            'image' => $file,
        ])->assertRedirect('/products');

        $productWithImage = Product::where('name', 'Keripik Kentang')->firstOrFail();
        $this->assertNotNull($productWithImage->image);
        Storage::disk('public')->assertExists($productWithImage->image);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Air Mineral']);

        $this->put("/products/{$product->id}", [
            'name' => 'Air Mineral 600ml',
            'description' => 'Botol sedang',
            'price' => 6000,
            'stock' => 30,
        ])->assertRedirect('/products');

        $this->assertSame('Air Mineral 600ml', $product->fresh()->name);

        $this->deleteJson("/products/{$productWithImage->id}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('products', ['id' => $productWithImage->id]);
        Storage::disk('public')->assertMissing($productWithImage->image);
    }
}
