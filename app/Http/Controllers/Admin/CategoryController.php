<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::latest()->paginate(10)  ;
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:categories',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = Category::create($validated);

        ActivityLog::log(auth()->id(), 'create_category', "Created category: {$category->name}", 'Category', $category->id);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:categories,code,' . $category->id,
            'description' => 'nullable|string|max:1000',
        ]);

        $oldValues = $category->toArray();
        $category->update($request->all());

        ActivityLog::log(auth()->id(), 'update_category', "Updated category: {$category->name}", 'Category', $category->id, $oldValues, $category->toArray());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->tools()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category with associated tools.');
        }

        $categoryName = $category->name;
        $category->delete();

        ActivityLog::log(auth()->id(), 'delete_category', "Deleted category: {$categoryName}", 'Category', $category->id);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
