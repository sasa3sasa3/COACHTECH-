<?php

namespace Tests\Unit;

use App\Http\Requests\IndexContactRequest;
use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class IndexContactRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
    }

    public function test_正しい検索条件ならバリデーションを通過する(): void
    {
        $category = Category::first();

        $data = [
            'keyword' => '山田',
            'gender' => 1,
            'category_id' => $category->id,
            'date' => '2026-11-30',
        ];

        $validator = Validator::make(
            $data,
            (new IndexContactRequest)->rules()
        );

        $this->assertTrue($validator->passes());
    }

    public function test_不正な性別の値はバリデーションエラーになる(): void
    {
        $data = [
            'gender' => 4,
        ];

        $validator = Validator::make(
            $data,
            (new IndexContactRequest)->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));
    }
}
