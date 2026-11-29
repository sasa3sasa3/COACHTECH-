<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexContactRequest;
use App\Http\Requests\Api\V1\StoreContactRequest;
use App\Http\Requests\Api\V1\UpdateContactRequest;
use App\Http\Resources\Api\V1\ContactResource;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    // お問い合わせ一覧
    public function index(IndexContactRequest $request)
    {
        $validated = $request->validated();

        $perPage = $validated['per_page'] ?? 20;
        $page = $validated['page'] ?? 1;

        $contacts = Contact::with(['category', 'tags'])
            ->keywordSearch($validated['keyword'] ?? null)
            ->genderSearch($validated['gender'] ?? null)
            ->categorySearch($validated['category_id'] ?? null)
            ->dateSearch($validated['date'] ?? null)
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return ContactResource::collection($contacts);
    }

    // お問い合わせ新規登録
    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();

        $tagIds = $validated['tag_ids'] ?? [];
        unset($validated['tag_ids']);

        $contact = Contact::create($validated);

        $contact->tags()->attach($tagIds);

        $contact->load(['category', 'tags']);

        return (new ContactResource($contact))
            ->response()
            ->setStatusCode(201);
    }

    // お問い合わせ詳細
    public function show(Contact $contact)
    {
        $contact->load(['category', 'tags']);

        return new ContactResource($contact);
    }

    // お問い合わせ更新
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $validated = $request->validated();

        if (array_key_exists('tag_ids', $validated)) {
            $tagIds = $validated['tag_ids'] ?? [];
            unset($validated['tag_ids']);

            $contact->tags()->sync($tagIds);
        } else {
            unset($validated['tag_ids']);
        }

        $contact->update($validated);

        $contact->load(['category', 'tags']);

        return new ContactResource($contact);
    }

    // お問い合わせ削除
    public function destroy(Contact $contact): JsonResponse
    {
        $contact->delete();

        return response()->json(null, 204);
    }
}
