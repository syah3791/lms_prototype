<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Inertia\Inertia;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::orderBy('order')->get();
        
        return Inertia::render('Materials', [
            'materials' => $materials,
        ]);
    }
}
