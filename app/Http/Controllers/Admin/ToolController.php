<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ToolController extends Controller
{

    public function index()
    {
        $tools = Tool::with('category')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        if ($tools->isEmpty() && $tools->currentPage() > 1) {
            return redirect()->route('admin.tools.index', [
                'page' => max(1, $tools->lastPage()),
            ]);
        }

        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.tools.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:tools',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:1',
            'available' => 'required|integer|min:0|lte:stock',
            'condition' => 'required|in:good,fair,poor',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/tools'), $imageName);
            $data['image'] = $imageName;
        }

        $tool = Tool::create($data);

        ActivityLog::log(auth()->id(), 'create_tool', "Created tool: {$tool->name}", 'Tool', $tool->id);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool created successfully.');
    }

    public function show(Tool $tool)
    {
        $tool->load('category');
        return view('admin.tools.show', compact('tool'));
    }

    public function edit(Tool $tool)
    {
        $categories = Category::all();
        return view('admin.tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:tools,code,' . $tool->id,
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:1',
            'available' => 'required|integer|min:0|lte:stock',
            'condition' => 'required|in:good,fair,poor',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $oldValues = $tool->toArray();
        
        if ($request->hasFile('image')) {
            if ($tool->image && file_exists(public_path('images/tools/' . $tool->image))) {
                unlink(public_path('images/tools/' . $tool->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/tools'), $imageName);
            $data['image'] = $imageName;
        }

        $tool->update($data);

        ActivityLog::log(auth()->id(), 'update_tool', "Updated tool: {$tool->name}", 'Tool', $tool->id, $oldValues, $tool->toArray());

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool updated successfully.');
    }

    public function destroy(Tool $tool)
    {
        if ($tool->loans()->count() > 0) {
            return redirect()->route('admin.tools.index')
                ->with('error', 'Cannot delete tool with loan history.');
        }

        if ($tool->image && file_exists(public_path('images/tools/' . $tool->image))) {
            unlink(public_path('images/tools/' . $tool->image));
        }

        $toolName = $tool->name;
        $tool->delete();

        ActivityLog::log(auth()->id(), 'delete_tool', "Deleted tool: {$toolName}", 'Tool', $tool->id);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool deleted successfully.');
    }
}
