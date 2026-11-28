<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\ProductType;
use Illuminate\Http\Request;

class ProductTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = ProductType::with(['creator', 'updater'])->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_eng', 'like', "%{$search}%")
                  ->orWhere('name_bang', 'like', "%{$search}%");
            });
        }

        $productTypes = $query->paginate(10)->withQueryString();
        $totalTypes = ProductType::count();

        return view('admin.product_types.index', compact('productTypes', 'search', 'totalTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_eng'  => ['required', 'string', 'max:255'],
            'name_bang' => ['required', 'string', 'max:255'],
        ], [
            'name_eng.required'  => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required' => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        ProductType::create($validated);

        return redirect()->route('admin.product-types.index')
            ->with('success', 'প্রোডাক্ট টাইপ সফলভাবে তৈরি করা হয়েছে!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return redirect()->route('admin.product-types.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $productType = ProductType::with(['creator', 'updater'])->findOrFail($id);

        return view('admin.product_types.edit', compact('productType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name_eng'  => ['required', 'string', 'max:255'],
            'name_bang' => ['required', 'string', 'max:255'],
        ], [
            'name_eng.required'  => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required' => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        $productType = ProductType::findOrFail($id);
        $productType->update($validated);

        return redirect()->route('admin.product-types.index')
            ->with('success', 'প্রোডাক্ট টাইপ সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $productType = ProductType::findOrFail($id);
        $productType->delete();

        return redirect()->route('admin.product-types.index')
            ->with('success', 'প্রোডাক্ট টাইপ সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
