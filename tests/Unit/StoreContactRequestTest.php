<?php

namespace Tests\Unit;

use App\Http\Requests\StoreContactRequest;
use App\Models\Category;
use App\Models\Tag;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TagSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreContactRequestTest extends TestCase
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

    public function test_正しい入力内容ならバリデーションを通過する(): void
    {
        $category = Category::first();
        $tag = Tag::first();
        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都千代田区',
            'building' => 'テストビル',
            'category_id' => $category->id,
            'detail' => 'お問い合わせ内容です。',
            'tag_ids' => [$tag->id],
        ];
        $validator = Validator::make(
            $data,
            (new StoreContactRequest)->rules()
        );
        $this->assertTrue($validator->passes());
    }

    public function test_必須項目が未入力ならバリデーションエラーになる(): void
    {
        $validator = Validator::make(
            [],
            (new StoreContactRequest)->rules()
        );
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('first_name'));
        $this->assertTrue($validator->errors()->has('last_name'));
        $this->assertTrue($validator->errors()->has('gender'));
        $this->assertTrue($validator->errors()->has('email'));
        $this->assertTrue($validator->errors()->has('tel'));
        $this->assertTrue($validator->errors()->has('address'));
        $this->assertTrue($validator->errors()->has('category_id'));
        $this->assertTrue($validator->errors()->has('detail'));
    }

    public function test_電話番号が不正な形式ならバリデーションエラーになる(): void
    {
        $data = [
            'tel' => '090-1234-5678',
        ];
        $validator = Validator::make(
            $data,
            (new StoreContactRequest)->rules()
        );
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('tel'));
    }
}
