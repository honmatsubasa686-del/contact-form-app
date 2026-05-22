<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $tags = Tag::all();
        
        return view('contact.index', compact('categories', 'tags'));
    }
    private function formatTel(array $data): string
    {
        return $data['tel1']. '-' .$data['tel2']. '-' .$data['tel3'];
    }

    public function confirm(StoreContactRequest $request)
    {
        $validated = $request->validated();

        $validated['tel'] =
            $validated['tel1'] . '-' .
            $validated['tel2'] . '-' .
            $validated['tel3'];

        $category = Category::find($validated['category_id']);

        $tags = Tag::whereIn('id', $validated['tags'] ?? [])->get();

        return view('contact.confirm', compact(
            'validated',
            'category',
            'tags'
            ));
    }

    public function thanks()
    {
        return view('contact.thanks');
    }

    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();

        $tel =
            $data['tel1'] . '-' .
            $data['tel2'] . '-' .
            $data['tel3'];

        $contact = Contact::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'email' => $data['email'],
            'tel' => $tel,
            'address' => $data['address'],
            'building' => $data['building'] ?? null,
            'category_id' => $data['category_id'],
            'detail' => $data['detail'],
        ]);

        $contact->tags()->sync($data['tags'] ?? []);

        return redirect()->route('thanks');
    }

    public function admin(Request $request)
    {
        $query = Contact::with('tags')
            ->orderBy('created_at', 'desc');

        $validated = $request->validate([
            'keyword' => 'nullable|string|max:255',
            'gender' => 'nullable|integer|in:0,1,2,3',
            'category_id' => 'nullable|integer|exists:categories,id',
            'date' => 'nullable|date',
        ]);

        // 名前（部分一致）
        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->keyword}%")
                  ->orWhere('last_name', 'like', "%{$request->keyword}%");
            });
        }

        // メール
        if ($request->filled('email')) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        // 性別
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // カテゴリ
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

         // 日付（created_at）
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        $contacts = $query->paginate(7);

        return view('admin.index', compact('contacts'));

    }
    public function show(Contact $contact)
    {
        $contact->load('tags', 'category');

        return view('admin.show', compact('contact'));
    }
    public function destroy(Contact $contact)
    {
        $contact->tags()->detach();

        $contact->delete();

        return redirect('/admin');
    }
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }
}
