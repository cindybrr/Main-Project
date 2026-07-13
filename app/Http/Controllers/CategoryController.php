<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories (Finance only).
     */
    public function index(Request $request)
    {
        $query = Category::query();

        // Search by name or description
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->latest()->paginate(10)->withQueryString();

        // Stats
        $stats = [
            'total'    => Category::count(),
            'with_desc' => Category::whereNotNull('description')->count(),
            'today'    => Category::whereDate('created_at', today())->count(),
        ];

        return view('finance.master-data.categories', compact('categories', 'stats'));
    }

    /**
     * Show create form (Finance only).
     */
    public function create()
    {
        return view('finance.master-data.categories-create');
    }

    /**
     * Store a newly created category (Finance only).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        Category::create($validated);

        return redirect()->route('finance.categories.index')
            ->with('toast', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Show edit form (Finance only).
     */
    public function edit(Category $category)
    {
        return view('finance.master-data.categories-edit', compact('category'));
    }

    /**
     * Update the specified category (Finance only).
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        $category->update($validated);

        return redirect()->route('finance.categories.index')
            ->with('toast', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified category (Finance only).
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('finance.categories.index')
            ->with('toast', 'Kategori berhasil dihapus.');
    }

    /**
     * API endpoint to get all categories (for dropdowns - accessible to all authenticated users).
     */
    public function apiAll()
    {
        return response()->json(Category::all());
    }
}