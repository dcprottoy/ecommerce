<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Banner::with(['creator', 'updater'])->orderBy('sort_order')->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('title_highlight', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%");
            });
        }

        $banners = $query->paginate(10)->withQueryString();
        $totalBanners = Banner::count();
        $activeBanners = Banner::where('status', 1)->count();

        return view('admin.banners.index', compact('banners', 'search', 'totalBanners', 'activeBanners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:255'],
            'title_highlight' => ['nullable', 'string', 'max:255'],
            'subtitle'        => ['nullable', 'string', 'max:1000'],
            'badge'           => ['nullable', 'string', 'max:100'],
            'offer_price'     => ['nullable', 'string', 'max:100'],
            'regular_price'   => ['nullable', 'string', 'max:100'],
            'discount_tag'    => ['nullable', 'string', 'max:100'],
            'btn_text'        => ['nullable', 'string', 'max:100'],
            'btn_url'         => ['nullable', 'string', 'max:500'],
            'image_file'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:4096'],
            'image_url'       => ['nullable', 'string', 'max:1000'],
            'bg_color'        => ['nullable', 'string', 'max:100'],
            'sort_order'      => ['nullable', 'integer', 'min:0'],
            'status'          => ['nullable', 'boolean'],
        ], [
            'title.required'      => 'ব্যানারের শিরোনাম (Title) লিখুন।',
            'image_file.image'    => 'সঠিক ছবি ফাইল নির্বাচন করুন (jpg, png, webp)।',
            'image_file.max'      => 'ছবির সাইজ সর্বোচ্চ ৪ মেগাবাইট হতে পারবে।',
        ]);

        $bannerData = $validated;
        unset($bannerData['image_file'], $bannerData['image_url']);

        // Handle Image
        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file');
            $filename = 'banner_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/banners');
            
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }
            
            $image->move($destinationPath, $filename);
            $bannerData['image'] = $filename;
        } elseif (!empty($request->input('image_url'))) {
            $bannerData['image'] = $request->input('image_url');
        }

        $bannerData['status'] = $request->has('status') ? 1 : 0;
        $bannerData['sort_order'] = $request->input('sort_order', 0) ?? 0;
        $bannerData['bg_color'] = $request->input('bg_color', 'slide-bg-dark') ?: 'slide-bg-dark';

        Banner::create($bannerData);

        return redirect()->route('admin.banners.index')
            ->with('success', 'নতুন ব্যানার সফলভাবে তৈরি করা হয়েছে!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $banner = Banner::with(['creator', 'updater'])->findOrFail($id);

        return view('admin.banners.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:255'],
            'title_highlight' => ['nullable', 'string', 'max:255'],
            'subtitle'        => ['nullable', 'string', 'max:1000'],
            'badge'           => ['nullable', 'string', 'max:100'],
            'offer_price'     => ['nullable', 'string', 'max:100'],
            'regular_price'   => ['nullable', 'string', 'max:100'],
            'discount_tag'    => ['nullable', 'string', 'max:100'],
            'btn_text'        => ['nullable', 'string', 'max:100'],
            'btn_url'         => ['nullable', 'string', 'max:500'],
            'image_file'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:4096'],
            'image_url'       => ['nullable', 'string', 'max:1000'],
            'bg_color'        => ['nullable', 'string', 'max:100'],
            'sort_order'      => ['nullable', 'integer', 'min:0'],
            'status'          => ['nullable', 'boolean'],
        ], [
            'title.required'      => 'ব্যানারের শিরোনাম (Title) লিখুন।',
            'image_file.image'    => 'সঠিক ছবি ফাইল নির্বাচন করুন (jpg, png, webp)।',
            'image_file.max'      => 'ছবির সাইজ সর্বোচ্চ ৪ মেগাবাইট হতে পারবে।',
        ]);

        $bannerData = $validated;
        unset($bannerData['image_file'], $bannerData['image_url']);

        // Handle Image
        if ($request->hasFile('image_file')) {
            // Remove previous local image if exists
            if (!empty($banner->image) && !str_starts_with($banner->image, 'http') && File::exists(public_path('uploads/banners/' . $banner->image))) {
                File::delete(public_path('uploads/banners/' . $banner->image));
            }

            $image = $request->file('image_file');
            $filename = 'banner_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/banners');
            
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }
            
            $image->move($destinationPath, $filename);
            $bannerData['image'] = $filename;
        } elseif (!empty($request->input('image_url'))) {
            $bannerData['image'] = $request->input('image_url');
        }

        $bannerData['status'] = $request->has('status') ? 1 : 0;
        $bannerData['sort_order'] = $request->input('sort_order', 0) ?? 0;
        $bannerData['bg_color'] = $request->input('bg_color', 'slide-bg-dark') ?: 'slide-bg-dark';

        $banner->update($bannerData);

        return redirect()->route('admin.banners.index')
            ->with('success', 'ব্যানার তথ্য সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        if (!empty($banner->image) && !str_starts_with($banner->image, 'http') && File::exists(public_path('uploads/banners/' . $banner->image))) {
            File::delete(public_path('uploads/banners/' . $banner->image));
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'ব্যানারটি সফলভাবে মুছে ফেলা হয়েছে!');
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->status = !$banner->status;
        $banner->save();

        $statusText = $banner->status ? 'সক্রিয়' : 'নিষ্ক্রিয়';

        return redirect()->route('admin.banners.index')
            ->with('success', "ব্যানারটি সফলভাবে {$statusText} করা হয়েছে!");
    }
}
