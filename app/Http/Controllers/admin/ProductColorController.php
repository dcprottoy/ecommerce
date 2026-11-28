<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\ProductColor;
use Illuminate\Http\Request;

class ProductColorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = ProductColor::with(['creator', 'updater'])->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_eng', 'like', "%{$search}%")
                  ->orWhere('name_bang', 'like', "%{$search}%")
                  ->orWhere('color_code', 'like', "%{$search}%");
            });
        }

        $colors = $query->paginate(10)->withQueryString();
        $totalColors = ProductColor::count();

        return view('admin.product_colors.index', compact('colors', 'search', 'totalColors'));
    }

    public function create()
    {
        return view('admin.product_colors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_eng'   => ['required', 'string', 'max:255'],
            'name_bang'  => ['required', 'string', 'max:255'],
            'color_code' => ['nullable', 'string', 'max:50'],
        ], [
            'name_eng.required'  => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required' => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        ProductColor::create($validated);

        return redirect()->route('admin.product-colors.index')
            ->with('success', 'প্রোডাক্ট কালার সফলভাবে তৈরি করা হয়েছে!');
    }

    public function show($id)
    {
        return redirect()->route('admin.product-colors.edit', $id);
    }

    public function edit($id)
    {
        $color = ProductColor::with(['creator', 'updater'])->findOrFail($id);

        return view('admin.product_colors.edit', compact('color'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name_eng'   => ['required', 'string', 'max:255'],
            'name_bang'  => ['required', 'string', 'max:255'],
            'color_code' => ['nullable', 'string', 'max:50'],
        ], [
            'name_eng.required'  => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required' => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        $color = ProductColor::findOrFail($id);
        $color->update($validated);

        return redirect()->route('admin.product-colors.index')
            ->with('success', 'প্রোডাক্ট কালার সফলভাবে আপডেট করা হয়েছে!');
    }

    public function destroy($id)
    {
        $color = ProductColor::findOrFail($id);
        $color->delete();

        return redirect()->route('admin.product-colors.index')
            ->with('success', 'প্রোডাক্ট কালার সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
