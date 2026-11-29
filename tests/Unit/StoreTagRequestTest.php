<?php

namespace Tests\Unit;

use App\Http\Requests\StoreTagRequest;
use Database\Seeders\TagSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreTagRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TagSeeder::class);
    }

    public function test_正しいタグ名ならバリデーションを通過する(): void
    {
        $data = [
            'name' => '新しいタグ',
        ];
        $validator = Validator::make(
            $data,
            (new StoreTagRequest)->rules()
        );
        $this->assertTrue($validator->passes());
    }

    public function test_タグ名が未入力ならバリデーションエラーになる(): void
    {
        $data = [];
        $validator = Validator::make(
            $data,
            (new StoreTagRequest)->rules()
        );
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_タグ名が50文字を超えるとバリデーションエラーになる(): void
    {
        $data = [
            'name' => str_repeat('あ', 51),
        ];
        $validator = Validator::make(
            $data,
            (new StoreTagRequest)->rules()
        );
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_登録済みのタグ名はバリデーションエラーになる(): void
    {
        $data = [
            'name' => '質問',
        ];
        $validator = Validator::make(
            $data,
            (new StoreTagRequest)->rules()
        );
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }
}
