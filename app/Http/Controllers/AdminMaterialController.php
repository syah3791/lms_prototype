<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminMaterialController extends Controller
{
    public function index()
    {
        $materials = Material::orderBy('order')->get();
        return Inertia::render('admin/Materials', [
            'materials' => $materials,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:embed,text',
            'order' => 'nullable|integer|min:0',
        ]);

        Material::create($validated);
        
        return redirect()->route('admin.materials.index')->with('success', 'Material created successfully');
    }

    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:embed,text',
            'order' => 'nullable|integer|min:0',
        ]);

        $material->update($validated);
        
        return redirect()->route('admin.materials.index')->with('success', 'Material updated successfully');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        
        return redirect()->route('admin.materials.index')->with('success', 'Material deleted successfully');
    }
}
