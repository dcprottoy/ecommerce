<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\ProductSubCategory;
use App\Models\Admin\ProductCategory;
use App\Models\Admin\ProductType;
use Illuminate\Http\Request;

class ProductSubCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $typeId = $request->input('product_type_id');
        $catId  = $request->input('product_category_id');

        $query = ProductSubCategory::with(['productType', 'productCategory', 'creator', 'updater'])->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_eng', 'like', "%{$search}%")
                  ->orWhere('name_bang', 'like', "%{$search}%");
            });
        }

        if ($typeId) {
            $query->where('product_type_id', $typeId);
        }

        if ($catId) {
            $query->where('product_category_id', $catId);
        }

        $subCategories = $query->paginate(10)->withQueryString();
        $productTypes = ProductType::orderBy('name_eng')->get();
        $productCategories = ProductCategory::orderBy('name_eng')->get();
        $totalSubCategories = ProductSubCategory::count();

        return view('admin.product_sub_categories.index', compact(
            'subCategories',
            'productTypes',
            'productCategories',
            'search',
            'typeId',
            'catId',
            'totalSubCategories'
        ));
    }

    public function create()
    {
        $productTypes = ProductType::orderBy('name_eng')->get();
        $productCategories = ProductCategory::orderBy('name_eng')->get();

        return view('admin.product_sub_categories.create', compact('productTypes', 'productCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type_id'     => ['required', 'exists:product_types,id'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'name_eng'            => ['required', 'string', 'max:255'],
            'name_bang'           => ['required', 'string', 'max:255'],
        ], [
            'product_type_id.required'     => 'প্রোডাক্ট টাইপ নির্বাচন করুন।',
            'product_type_id.exists'       => 'নির্বাচিত প্রোডাক্ট টাইপটি সঠিক নয়।',
            'product_category_id.required' => 'প্রোডাক্ট ক্যাটাগরি নির্বাচন করুন।',
            'product_category_id.exists'   => 'নির্বাচিত ক্যাটাগরি সঠিক নয়।',
            'name_eng.required'            => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required'           => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        ProductSubCategory::create($validated);

        return redirect()->route('admin.product-sub-categories.index')
            ->with('success', 'প্রোডাক্ট সাব-ক্যাটাগরি সফলভাবে তৈরি করা হয়েছে!');
    }

    public function show($id)
    {
        return redirect()->route('admin.product-sub-categories.edit', $id);
    }

    public function edit($id)
    {
        $subCategory = ProductSubCategory::with(['productType', 'productCategory', 'creator', 'updater'])->findOrFail($id);
        $productTypes = ProductType::orderBy('name_eng')->get();
        $productCategories = ProductCategory::where('product_type_id', $subCategory->product_type_id)->orderBy('name_eng')->get();

        return view('admin.product_sub_categories.edit', compact('subCategory', 'productTypes', 'productCategories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_type_id'     => ['required', 'exists:product_types,id'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'name_eng'            => ['required', 'string', 'max:255'],
            'name_bang'           => ['required', 'string', 'max:255'],
        ], [
            'product_type_id.required'     => 'প্রোডাক্ট টাইপ নির্বাচন করুন।',
            'product_type_id.exists'       => 'নির্বাচিত প্রোডাক্ট টাইপটি সঠিক নয়।',
            'product_category_id.required' => 'প্রোডাক্ট ক্যাটাগরি নির্বাচন করুন।',
            'product_category_id.exists'   => 'নির্বাচিত ক্যাটাগরি সঠিক নয়।',
            'name_eng.required'            => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required'           => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        $subCategory = ProductSubCategory::findOrFail($id);
        $subCategory->update($validated);

        return redirect()->route('admin.product-sub-categories.index')
            ->with('success', 'প্রোডাক্ট সাব-ক্যাটাগরি সফলভাবে আপডেট করা হয়েছে!');
    }

    public function destroy($id)
    {
        $subCategory = ProductSubCategory::findOrFail($id);
        $subCategory->delete();

        return redirect()->route('admin.product-sub-categories.index')
            ->with('success', 'প্রোডাক্ট সাব-ক্যাটাগরি সফলভাবে মুছে ফেলা হয়েছে!');
    }

    public function getCategoriesByType($typeId)
    {
        $categories = ProductCategory::where('product_type_id', $typeId)
            ->select('id', 'name_eng', 'name_bang')
            ->orderBy('name_eng')
            ->get();

        return response()->json($categories);
    }
}
