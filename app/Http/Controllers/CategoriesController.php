<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CategoryRequest;
use App\Models\User;

class CategoriesController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user && $user->hasRole(User::ROLE_ADMIN);
        $this->authorize('canView', Category::class);
        $query = Category::query()
            ->with(['creator:id,name']);

        if (!$isAdmin) {
            $query->where('school_id', $user->school_id);
        }else{
            $query->whereNull('school_id')->where('is_admin_default',true);
        }

        $categories = $query->orderByDesc('is_admin_default')
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();
        $this->authorize('create', Category::class);
        Category::create([
            'school_id' => $user->school_id,
            'created_by' => $user->id,
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'is_admin_default' => false,
            'is_default' => false,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created');
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole(User::ROLE_ADMIN);

        // Prevent editing admin defaults by non-admins
        if ($category->is_admin_default && !$isAdmin) {
            abort(403);
        }
        // Prevent editing school default copies by non-matching schools
        // if (!$isAdmin && (int)$category->school_id !== (int)($user->school_id ?? 0)) {
        //     abort(403);
        // }


        $this->authorize('update', $category);
        $data = $request->validated();
        $category->fill($data);
        $category->save();
        return redirect()->route('categories.index')->with('success', 'Category updated');
    }

    public function destroy(Category $category)
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole(User::ROLE_ADMIN);

        // Protect admin default and school default categories
        if ($category->is_admin_default || $category->is_default) {
            return redirect()->route('categories.index')->with('error', 'Default categories cannot be deleted');
        }

        // Access control: admin OR same school
        if (!$isAdmin && ((int)$category->school_id !== (int)($user->school_id ?? 0))) {
            abort(403, 'You are not authorized to delete this category');
        }
        $this->authorize('delete', $category);

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted');
    }
}
