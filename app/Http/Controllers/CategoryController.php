<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::select("SELECT * FROM categories ORDER BY id DESC");
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        DB::insert(
            "INSERT INTO categories (name, description, created_at, updated_at)
             VALUES (:name, :description, NOW(), NOW())",
            [
                'name'        => $request->name,
                'description' => $request->description,
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $category = DB::select("SELECT * FROM categories WHERE id = ?", [$id]);
        if (empty($category)) abort(404);
        return view('categories.show', ['category' => $category[0]]);
    }

    public function edit(string $id)
    {
        $category = DB::select("SELECT * FROM categories WHERE id = ?", [$id]);
        if (empty($category)) abort(404);
        return view('categories.edit', ['category' => $category[0]]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        DB::update(
            "UPDATE categories SET name = :name, description = :description, updated_at = NOW()
             WHERE id = :id",
            [
                'name'        => $request->name,
                'description' => $request->description,
                'id'          => $id,
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        DB::delete("DELETE FROM categories WHERE id = ?", [$id]);
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}