<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ContactSeeder;
use Database\Seeders\TagSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UserSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            ContactSeeder::class,
        ]);
    }

    public function test_認証されたユーザーは管理画面にアクセスできる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)
            ->get(route('admin.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.index');
    }

    public function test_未認証ユーザーはログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('admin.index'));

        $response->assertRedirect('/login');
    }

    public function test_管理画面にお問い合わせ一覧が表示される(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)->get(route('admin.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.index');
        $response->assertViewHas('contacts');
        $response->assertViewHas('categories');
        $response->assertViewHas('tags');
    }

    public function test_7件ごとにページネーションされる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)->get(route('admin.index'));
        $response->assertStatus(200);

        $contacts = $response->viewData('contacts');
        $this->assertCount(7, $contacts->items());
        $this->assertEquals(7, $contacts->perPage());
    }

    public function test_お問い合わせ詳細ページが表示される(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $contact = Contact::firstOrFail();

        $response = $this->actingAs($user)->get(route('admin.contact.show', $contact));

        $response->assertStatus(200);
        $response->assertViewIs('admin.show');
        $response->assertViewHas('contact', $contact);
    }

    public function test_お問い合わせを削除できる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $contact = Contact::firstOrFail();

        $response = $this->actingAs($user)
            ->delete(route('admin.contact.destroy', $contact));

        $response->assertRedirect(route('admin.index'));
        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }
}
