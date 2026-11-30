<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TagSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            CategorySeeder::class,
            TagSeeder::class,
        ]);
    }

    public function test_お問い合わせフォーム入力ページが表示される(): void
    {
        $response = $this->get(route('contact.index'));
        $response->assertStatus(200);
        $response->assertViewIs('contact.index');
        $response->assertViewHas('categories');
        $response->assertViewHas('tags');
    }

    public function test_サンクスページが表示される(): void
    {
        $response = $this->get(route('contact.thanks'));
        $response->assertStatus(200);
        $response->assertViewIs('contact.thanks');
    }

    public function test_確認ページに入力内容が表示される(): void
    {
        $category = Category::first();
        $tag = Tag::first();
        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '千駄ヶ谷マンション305',
            'category_id' => $category->id,
            'detail' => 'お問い合わせ内容',
            'tag_ids' => [$tag->id],
        ];

        $response = $this->post(route('contact.confirm'), $data);

        $response->assertStatus(200);
        $response->assertViewIs('contact.confirm');
        $response->assertViewHas('validated');
        $response->assertViewHas('category');
        $response->assertViewHas('tags');
        $response->assertSee('山田');
        $response->assertSee('太郎');
        $response->assertSee('test@example.com');
        $response->assertSee('お問い合わせ内容');
    }

    public function test_必須項目が未入力の場合は確認ページに進めずバリデーションエラー(): void
    {
        $category = Category::first();
        $data = [
            'first_name' => '',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'category_id' => $category->id,
            'detail' => 'お問い合わせ内容',
        ];

        $response = $this->post(route('contact.confirm'), $data);
        $response->assertRedirect();
        $response->assertSessionHasErrors('first_name');
    }

    public function test_お問い合わせが保存されサンクスページにリダイレクトされる(): void
    {
        $category = Category::first();
        $tag = Tag::first();
        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '千駄ヶ谷マンション305',
            'category_id' => $category->id,
            'detail' => 'お問い合わせ内容',
            'tag_ids' => [$tag->id],
        ];

        $response = $this->post(route('contact.store'), $data);
        $response->assertRedirect(route('contact.thanks'));

        $this->assertDatabaseHas('contacts', [
            'first_name' => '山田',
            'last_name' => '太郎',
            'email' => 'test@example.com',
        ]);

        $this->assertDatabaseHas('contact_tag', [
            'contact_id' => Contact::where('email', 'test@example.com')->first()->id,
            'tag_id' => $tag->id,
        ]);
    }
}
