<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TagSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactApiTest extends TestCase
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

    public function test_お問い合わせ一覧を取得できる(): void
    {
        Contact::factory()->create();

        $response = $this->getJson('/api/v1/contacts');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'category',
                    'first_name',
                    'last_name',
                    'gender',
                    'email',
                    'tel',
                    'address',
                    'building',
                    'detail',
                    'tags',
                    'created_at',
                    'updated_at',
                ],
            ],
            'links',
            'meta',
        ]);

        $response->assertJsonCount(1, 'data');

        $response->assertJsonPath('meta.total', 1);
    }

    public function test_お問い合わせ詳細を取得できる(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->getJson('/api/v1/contacts/'.$contact->id);

        $response->assertStatus(200);

        $response->assertJsonPath('data.id', $contact->id);

        $response->assertJsonStructure([
            'data' => [
                'id',
                'category' => ['id', 'content'],
                'tags',
            ],
        ]);
    }

    public function test_お問い合わせを新規登録できる(): void
    {
        $category = Category::firstOrFail();
        $tag = Tag::firstOrFail();

        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '千駄ヶ谷マンション305',
            'category_id' => $category->id,
            'detail' => 'APIテストからの登録です。',
            'tag_ids' => [$tag->id],
        ];

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertCreated();

        $this->assertDatabaseHas('contacts', [
            'first_name' => '山田',
            'last_name' => '太郎',
            'email' => 'test@example.com',
        ]);

        $this->assertDatabaseHas('contact_tag', [
            'contact_id' => $response->json('data.id'),
            'tag_id' => $tag->id,
        ]);
    }

    public function test_お問い合わせを更新できる(): void
    {
        $contact = Contact::factory()->create();

        $category = Category::firstOrFail();
        $tag = Tag::firstOrFail();

        $data = [
            'first_name' => '更新後',
            'last_name' => '太郎',
            'gender' => 2,
            'email' => 'update@example.com',
            'tel' => '09098765432',
            'address' => '東京都更新区',
            'building' => '更新マンション',
            'category_id' => $category->id,
            'detail' => 'APIテストから更新しました。',
            'tag_ids' => [$tag->id],
        ];

        $response = $this->putJson('/api/v1/contacts/'.$contact->id, $data);

        $response->assertOk();

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'first_name' => '更新後',
            'email' => 'update@example.com',
        ]);

        $this->assertDatabaseHas('contact_tag', [
            'contact_id' => $contact->id,
            'tag_id' => $tag->id,
        ]);
    }

    public function test_お問い合わせを削除できる(): void
    {
        $contact = Contact::factory()->create();
        $tag = Tag::firstOrFail();

        $contact->tags()->attach($tag->id);

        $response = $this->deleteJson('/api/v1/contacts/'.$contact->id);

        $response->assertNoContent();

        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);

        $this->assertDatabaseMissing('contact_tag', [
            'contact_id' => $contact->id,
            'tag_id' => $tag->id,
        ]);
    }

    public function test_一覧でバリデーションエラー時に422を返す(): void
    {
        $response = $this->getJson('/api/v1/contacts?gender=4');

        $response->assertUnprocessable();
    }

    public function test_必須項目が不足していると作成時に422を返す(): void
    {
        $response = $this->postJson('/api/v1/contacts', []);

        $response->assertUnprocessable();
    }

    public function test_必須項目が不足していると更新時に422を返す(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->putJson('/api/v1/contacts/'.$contact->id, []);

        $response->assertUnprocessable();
    }

    public function test_存在しない_i_dを指定すると詳細取得時に404を返す(): void
    {
        $response = $this->getJson('/api/v1/contacts/99999');

        $response->assertNotFound();
    }

    public function test_存在しない_i_dを指定すると更新時に404を返す(): void
    {
        $response = $this->putJson('/api/v1/contacts/99999', []);

        $response->assertNotFound();
    }

    public function test_存在しない_i_dを指定すると削除時に404を返す(): void
    {
        $response = $this->deleteJson('/api/v1/contacts/99999');

        $response->assertNotFound();
    }
}
