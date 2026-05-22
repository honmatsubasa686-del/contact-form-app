<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Resources\Api\V1\ContactResource;
use App\Http\Requests\Api\V1\StoreContactRequest;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::with(['category', 'tags']);

        if ($request->keyword) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->keyword}%")
                    ->orWhere('last_name', 'like', "%{$request->keyword}%")
                    ->orWhere('email', 'like', "%{$request->keyword}%");
            });
        }

        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        return ContactResource::collection(
            $query->latest()->paginate(20)
        );
    }

    public function show(Contact $contact)
    {
        return new ContactResource($contact->load(['category', 'tags']));
    }

    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();

        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $data['tel'] =
            $data['tel1'] . '-' .
            $data['tel2'] . '-' .
            $data['tel3'];

        unset($data['tel1'], $data['tel2'], $data['tel3']);

        $contact = Contact::create($data);

        $contact->tags()->sync($tagIds);

        return response()->json(new ContactResource($contact), 201);
    }

    public function update(StoreContactRequest $request, Contact $contact)
    {
        $data = $request->validated();

        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $contact->update($data);

        $contact->tags()->sync($tagIds);

        $contact->load(['category', 'tags']);

        return response()->json(new ContactResource($contact), 200);
    }

    public function destroy(Contact $contact)
    {
        $contact->tags()->detach();

        $contact->delete();

        return response()->json([
            'message' => 'Deleted successfully'
            ], 200);
    }
}