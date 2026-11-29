<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TagSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTest extends TestCase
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

    public function test_1つのカテゴリと複数のお問い合わせを紐づけできる(): void
    {
        $category = Category::first();
        $contacts = Contact::factory()->count(2)->create(['category_id' => $category->id]);

        $this->assertCount(2, $category->contacts);
    }

    public function test_1つのお問い合わせは特定のカテゴリに属する(): void
    {
        $category = Category::first();

        $contact = Contact::factory()->create(['category_id' => $category->id]);

        $this->assertInstanceOf(Category::class, $contact->category);
        $this->assertEquals($category->id, $contact->category->id);
    }

    public function test_1つのお問い合わせに複数のタグを紐づけできる(): void
    {
        $contact = Contact::factory()->create();

        $tags = Tag::take(2)->pluck('id');

        $contact->tags()->attach($tags);

        $this->assertCount(2, $contact->tags);
    }

    public function test_syncでお問い合わせのタグを入れ替えできる(): void
    {
        $contact = Contact::factory()->create();

        $tags = Tag::take(3)->pluck('id');

        // 最初にタグ1・タグ2を紐づける
        $contact->tags()->sync($tags->take(2));

        // 次にタグ2・タグ3へ入れ替える
        $contact->tags()->sync($tags->skip(1));

        $this->assertEqualsCanonicalizing(
            $tags->skip(1)->all(),
            $contact->fresh()->tags->pluck('id')->all()
        );
    }

    public function test_1つのタグに複数のお問い合わせを紐づけできる(): void
    {
        $tag = Tag::first();

        $contacts = Contact::factory()->count(2)->create();

        foreach ($contacts as $contact) {
            $contact->tags()->attach($tag->id);
        }

        $this->assertCount(2, $tag->contacts);
    }
}
