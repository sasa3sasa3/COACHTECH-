<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Tests\TestCase;

class AdminCsvTest extends TestCase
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

    public function test_cs_vをダウンロードできる()
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)
            ->get(route('admin.contact.export'));

        $response->assertOk();
        $response->assertDownload();
    }

    public function test_フィルタ条件に一致するデータを_cs_vでダウンロードできる()
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $category = Category::firstOrFail();

        Contact::factory()->create([
            'category_id' => $category->id,
            'last_name' => '山田',
            'first_name' => '太郎',
            'gender' => 1,
        ]);

        Contact::factory()->create([
            'category_id' => $category->id,
            'last_name' => '佐藤',
            'first_name' => '花子',
            'gender' => 2,
        ]);

        $response = $this->actingAs($user)->get(route('admin.contact.export', [
            'keyword' => '山田',
        ]));

        $response->assertOk();
        $response->assertDownload();

        $this->assertInstanceOf(StreamedResponse::class, $response->baseResponse);

        ob_start();
        $response->baseResponse->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('山田 太郎', $csv);

        $this->assertStringNotContainsString('佐藤 花子', $csv);
    }

    public function test_無指定時は新着順で_cs_vが出力される()
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $category = Category::firstOrFail();

        $oldContact = Contact::factory()->create([
            'category_id' => $category->id,
            'last_name' => '古い',
            'first_name' => 'お問い合わせ',
            'created_at' => now()->subDays(2),
        ]);

        $newContact = Contact::factory()->create([
            'category_id' => $category->id,
            'last_name' => '新しい',
            'first_name' => 'お問い合わせ',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.contact.export'));

        $response->assertOk();
        $response->assertDownload();

        ob_start();
        $response->baseResponse->sendContent();
        $csv = ob_get_clean();

        $newPosition = strpos($csv, '新しい お問い合わせ');
        $oldPosition = strpos($csv, '古い お問い合わせ');

        $this->assertLessThan($oldPosition, $newPosition);
    }
}
