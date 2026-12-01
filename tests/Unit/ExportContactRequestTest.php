<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportContactRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UserSeeder::class,
            CategorySeeder::class,
        ]);
    }

    public function test_正しい検索条件なら_cs_vをダウンロードできる()
    {

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $category = Category::firstOrFail();

        $response = $this->actingAs($user)->get(route('admin.contact.export', [
            'keyword' => '山田',
            'gender' => 1,
            'category_id' => $category->id,
            'date' => now()->toDateString(),
        ]));

        $response->assertOk();
    }

    public function test_不正な性別の場合はバリデーションエラーになる()
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)->getJson(route('admin.contact.export', [
            'gender' => 4,
        ]));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('gender');
    }

    public function test_存在しないカテゴリ_i_dの場合はバリデーションエラーになる()
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)->getJson(route('admin.contact.export', [
            'category_id' => 9999,
        ]));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('category_id');
    }
}
