<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Text;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    $texts = Text::with(['author', 'category'])
        ->latest()
        ->get();

    $users = User::with('role')
        ->orderBy('id')
        ->get();

    $roles = Role::orderBy('id')
        ->get();

    $categories = Category::orderBy('name')
        ->get();

    return view('admin', compact('texts', 'users', 'roles', 'categories'));
}

    public function updateRole(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя менять собственную роль.');
        }

        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->role_id = $validated['role_id'];
        $user->save();

        return back()->with('success', 'Роль пользователя изменена.');
    }

    public function toggleBlock(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя заблокировать самого себя.');
        }

        $user->is_blocked = !$user->is_blocked;
        $user->save();

        return back()->with('success', 'Статус пользователя изменён.');
    }

    public function destroyText(Text $text)
    {
        $text->delete();

        return back()->with('success', 'Новость удалена.');
    }

public function editText(Text $text)
{
    $categories = Category::orderBy('name')->get();

    return view('admin-edit-text', compact('text', 'categories'));
}

    public function updateText(Request $request, Text $text)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'text' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $text->heading = $validated['heading'];
        $text->text = $validated['text'];
        $text->category_id = $validated['category_id'];
        $text->save();

        return redirect()->route('admin')
            ->with('success', 'Статья успешно изменена.');
    }
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ], [
            'name.required' => 'Введите название категории.',
            'name.unique' => 'Такая категория уже существует.',
        ]);

        Category::create($validated);

        return redirect()->route('admin')
            ->with('success', 'Категория добавлена.');
    }


    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'Введите название категории.',
            'name.unique' => 'Такая категория уже существует.',
        ]);

        $category->name = $validated['name'];
        $category->save();

        return redirect()->route('admin')
            ->with('success', 'Категория переименована.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->texts()->exists()) {
            return redirect()->route('admin')
                ->with('error', 'Нельзя удалить категорию, в которой есть статьи.');
        }

        $category->delete();

        return redirect()->route('admin')
            ->with('success', 'Категория удалена.');
    }
}