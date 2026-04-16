<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index(Request $request)
    {
        $query = Tool::with('category')
            ->where('available', '>', 0);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $tools = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        if ($tools->isEmpty() && $tools->currentPage() > 1) {
            return redirect()->route('peminjam.tools.index', array_merge(
                $request->except('page'),
                ['page' => max(1, $tools->lastPage())]
            ));
        }
        $categories = Category::all();

        return view('peminjam.tools.index', compact('tools', 'categories'));
    }

    public function show(Tool $tool)
    {
        $tool->load('category');
        
        $relatedTools = Tool::where('category_id', $tool->category_id)
            ->where('id', '!=', $tool->id)
            ->where('available', '>', 0)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('peminjam.tools.show', compact('tool', 'relatedTools'));
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $tools = Tool::with('category')
            ->where('available', '>', 0)
            ->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        return response()->json($tools);
    }
}
