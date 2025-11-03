<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    /**
     * Menampilkan daftar semua resep.
     */
    public function index()
    {
        $recipes = Recipe::latest()->paginate(9);
        return view('recipes.index', compact('recipes'));
    }
    /**
     * Menampilkan daftar resep favorit.
     */
    public function favorites()
    {
        $recipes = Recipe::where('is_favorite', true)->latest()->paginate(9);
        return view('recipes.favorites', compact('recipes'));
    }
    /**
     * Menampilkan form untuk membuat resep baru.
     */
    public function create()
    {
        return view('recipes.form');
    }
    /**
     * Menyimpan resep baru ke dalam database. (CREATE)
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        // Logika untuk upload gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('recipes', 'public');
            $validatedData['image'] = basename($imagePath);
        }
        Recipe::create($validatedData);
        return redirect()->route('recipes.index')->with('success', 'Resep berhasil ditambahkan!');
    }
    /**
     * Menampilkan detail satu resep.
     */
    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }
    /**
     * Menampilkan form untuk mengedit resep.
     */
    public function edit(Recipe $recipe)
    {
        return view('recipes.form', compact('recipe'));
    }
    /**
     * Memperbarui data resep di database. (UPDATE)
     */
    public function update(Request $request, Recipe $recipe)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // Logika untuk update gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($recipe->image) {
                Storage::disk('public')->delete('recipes/' . $recipe->image);
            }

            $imagePath = $request->file('image')->store('recipes', 'public');
            $validatedData['image'] = basename($imagePath);
        }

        $recipe->update($validatedData);
        return redirect()->route('recipes.show', $recipe)->with('success', 'Resep berhasil diperbarui!');
    }
    /**
     * Menghapus resep dari database. (DELETE)
     */
    public function destroy(Recipe $recipe)
    {
        // Hapus gambar dari storage jika ada
        if ($recipe->image) {
            Storage::disk('public')->delete('recipes/' . $recipe->image);
        }

        $recipe->delete();
        return redirect()->route('recipes.index')->with('success', 'Resep berhasil dihapus!');
    }
    /**
     * Mengubah status favorit sebuah resep.
     */
    public function toggleFavorite(Recipe $recipe)
    {
        $recipe->is_favorite = !$recipe->is_favorite;
        $recipe->save();

        $message = $recipe->is_favorite ? 'Resep ditambahkan ke favorit!' : 'Resep dihapus dari favorit.';

        return back()->with('success', $message);
    }
}

