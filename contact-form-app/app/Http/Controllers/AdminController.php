<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::with('tags', 'category')
            ->orderBy('created_at', 'desc');

        $contacts = $query->paginate(7);

        return view('admin.index', compact('contacts'));
    }
}
