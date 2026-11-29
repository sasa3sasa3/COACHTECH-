<?php

namespace Tests\Unit;

use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Database\Seeders\TagSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UpdateTagRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(TagSeeder::class);
    }

    private function makeValidator(array $data, Tag $tag)
    {
        $request = UpdateTagRequest::create(
            route('admin.tags.update', $tag),
            'PUT',
            $data
        );

        $route = app('router')->getRoutes()->match($request);
        $route->setParameter('tag', $tag);

        $request->setRouteResolver(fn () => $route);

        return Validator::make($data, $request->rules());
    }

    public function test_自分自身のタグ名はそのまま使用できる(): void
    {
        $tag = Tag::first();

        $validator = $this->makeValidator([
            'name' => $tag->name,
        ], $tag);

        $this->assertTrue($validator->passes());
    }

    public function test_他のタグが使用している名前には変更できない(): void
    {
        $tag = Tag::first();
        $anotherTag = Tag::skip(1)->first();

        $validator = $this->makeValidator([
            'name' => $anotherTag->name,
        ], $tag);

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_タグ名が未入力ならバリデーションエラーになる(): void
    {
        $tag = Tag::first();

        $validator = $this->makeValidator([], $tag);

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_タグ名が50文字を超えるとバリデーションエラーになる(): void
    {
        $tag = Tag::first();

        $validator = $this->makeValidator([
            'name' => str_repeat('あ', 51),
        ], $tag);

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }
}
