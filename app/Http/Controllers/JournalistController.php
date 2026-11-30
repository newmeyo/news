<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Text;
use Illuminate\Http\Request;

class JournalistController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('journalist', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'text' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        Text::create([
            'heading' => $validated['heading'],
            'text' => $validated['text'],
            'category_id' => $validated['category_id'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('home')
            ->with('success', 'Статья успешно опубликована!');
    }
}