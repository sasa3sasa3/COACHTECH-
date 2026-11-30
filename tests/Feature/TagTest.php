<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\User;
use Database\Seeders\TagSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UserSeeder::class,
            TagSeeder::class,
        ]);
    }

    public function test_タグを追加できる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response = $this->actingAs($user)->post(route('admin.tags.store'), [
            'name' => 'テストタグ',
        ]);

        $response->assertRedirect(route('admin.index'));
        $this->assertDatabaseHas('tags', [
            'name' => 'テストタグ',
        ]);
    }

    public function test_タグ編集画面を表示できる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $tag = Tag::firstOrFail();

        $response = $this->actingAs($user)->get(route('admin.tags.edit', $tag));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.edit');
        $response->assertViewHas('tag', $tag);
    }

    public function test_タグを更新できる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $tag = Tag::firstOrFail();

        $response = $this->actingAs($user)->put(route('admin.tags.update', $tag), [
            'name' => '更新後のタグ',
        ]);

        $response->assertRedirect(route('admin.index'));
        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => '更新後のタグ',
        ]);
    }

    public function test_タグを削除できる(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $tag = Tag::firstOrFail();

        $response = $this->actingAs($user)->delete(route('admin.tags.destroy', $tag));

        $response->assertRedirect(route('admin.index'));
        $this->assertDatabaseMissing('tags', [
            'id' => $tag->id,
        ]);
    }
}
