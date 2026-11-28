<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\ProductCategory;
use App\Models\Admin\ProductType;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $typeId = $request->input('product_type_id');

        $query = ProductCategory::with(['productType', 'creator', 'updater'])->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_eng', 'like', "%{$search}%")
                  ->orWhere('name_bang', 'like', "%{$search}%");
            });
        }

        if ($typeId) {
            $query->where('product_type_id', $typeId);
        }

        $productCategories = $query->paginate(10)->withQueryString();
        $productTypes = ProductType::orderBy('name_eng')->get();
        $totalCategories = ProductCategory::count();

        return view('admin.product_categories.index', compact('productCategories', 'productTypes', 'search', 'typeId', 'totalCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productTypes = ProductType::orderBy('name_eng')->get();

        return view('admin.product_categories.create', compact('productTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type_id' => ['required', 'exists:product_types,id'],
            'name_eng'        => ['required', 'string', 'max:255'],
            'name_bang'       => ['required', 'string', 'max:255'],
        ], [
            'product_type_id.required' => 'প্রোডাক্ট টাইপ নির্বাচন করুন (Select Product Type)',
            'product_type_id.exists'   => 'নির্বাচিত প্রোডাক্ট টাইপটি সঠিক নয়।',
            'name_eng.required'        => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required'       => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        ProductCategory::create($validated);

        return redirect()->route('admin.product-categories.index')
            ->with('success', 'প্রোডাক্ট ক্যাটাগরি সফলভাবে তৈরি করা হয়েছে!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return redirect()->route('admin.product-categories.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $productCategory = ProductCategory::with(['productType', 'creator', 'updater'])->findOrFail($id);
        $productTypes = ProductType::orderBy('name_eng')->get();

        return view('admin.product_categories.edit', compact('productCategory', 'productTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_type_id' => ['required', 'exists:product_types,id'],
            'name_eng'        => ['required', 'string', 'max:255'],
            'name_bang'       => ['required', 'string', 'max:255'],
        ], [
            'product_type_id.required' => 'প্রোডাক্ট টাইপ নির্বাচন করুন (Select Product Type)',
            'product_type_id.exists'   => 'নির্বাচিত প্রোডাক্ট টাইপটি সঠিক নয়।',
            'name_eng.required'        => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required'       => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        $productCategory = ProductCategory::findOrFail($id);
        $productCategory->update($validated);

        return redirect()->route('admin.product-categories.index')
            ->with('success', 'প্রোডাক্ট ক্যাটাগরি সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $productCategory = ProductCategory::findOrFail($id);
        $productCategory->delete();

        return redirect()->route('admin.product-categories.index')
            ->with('success', 'প্রোডাক্ট ক্যাটাগরি সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
