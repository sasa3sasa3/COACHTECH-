<?php

namespace Tests\Unit\Api\V1;

use App\Models\Category;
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

    public function test_正しい検索条件ならバリデーションを通過する(): void
    {
        $category = Category::first();

        $response = $this->getJson('/api/v1/contacts?'.http_build_query([
            'keyword' => 'テスト',
            'gender' => 1,
            'category_id' => $category->id,
            'date' => '2026-11-30',
            'page' => 1,
            'per_page' => 20,
        ]));

        $response->assertStatus(200);
    }

    public function test_検索するときキーワードの不正な値はバリデーションエラーになる(): void
    {
        $keyword = str_repeat('a', 256);

        $response = $this->getJson('/api/v1/contacts?'.http_build_query([
            'keyword' => $keyword,
        ]));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['keyword']);
    }

    public function test_検索するとき性別の不正な値はバリデーションエラーになる(): void
    {
        $response = $this->getJson('/api/v1/contacts?gender=4');

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['gender']);
    }

    public function test_検索するとき1ページあたりの件数の不正な値はバリデーションエラーになる(): void
    {
        $response = $this->getJson('/api/v1/contacts?per_page=101');

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['per_page']);
    }

    private function validData(): array
    {
        return [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '千駄ヶ谷マンション305',
            'category_id' => Category::first()->id,
            'detail' => 'お問い合わせ内容です。',
            'tag_ids' => [Tag::first()->id],
        ];

    }

    public function test_作成するとき正しい入力ならお問い合わせを登録できる(): void
    {
        $response = $this->postJson('/api/v1/contacts', $this->validData());

        $response->assertCreated();
    }

    public function test_作成するとき姓が未入力ならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        unset($data['first_name']);

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['first_name']);
    }

    public function test_作成するとき名が未入力ならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        unset($data['last_name']);

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['last_name']);
    }

    public function test_作成するとき性別の不正な値はバリデーションエラーになる(): void
    {
        $data = $this->validData();
        $data['gender'] = 4;

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['gender']);
    }

    public function test_作成するときメールアドレスの形式が不正ならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        $data['email'] = 'invalid-email';

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_作成するとき電話番号の形式が不正ならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        $data['tel'] = '090-1234-5678';

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['tel']);
    }

    public function test_作成するとき住所が未入力ならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        unset($data['address']);

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['address']);
    }

    public function test_作成するとき存在しないカテゴリー_i_dならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        $data['category_id'] = 999;

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['category_id']);
    }

    public function test_作成するときお問い合わせ内容が120文字を超えるとバリデーションエラーになる(): void
    {
        $data = $this->validData();
        $data['detail'] = str_repeat('あ', 121);

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['detail']);
    }

    public function test_存在しないタグ_i_dならバリデーションエラーになる(): void
    {
        $data = $this->validData();
        $data['tag_ids'] = [999];

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['tag_ids.0']);
    }
}
