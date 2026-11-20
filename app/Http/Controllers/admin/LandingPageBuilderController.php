<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductCombo;
use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class LandingPageBuilderController extends Controller
{
    /**
     * Display a list of all landing pages.
     */
    public function index()
    {
        $landingPages = Product::with(['images', 'combos'])
            ->withCount('orders')
            ->latest()
            ->get();

        $totalLandingPages = $landingPages->count();
        $activePages = $landingPages->where('is_active', true)->count();
        $totalOrders = Order::count();

        return view('admin.landingpage.index', compact(
            'landingPages',
            'totalLandingPages',
            'activePages',
            'totalOrders'
        ));
    }

    /**
     * Show the form to create a new landing page.
     */
    public function create()
    {
        return view('admin.landingpage.create');
    }

    /**
     * Store a newly created landing page in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'slug'           => 'nullable|string|max:255|unique:products,slug',
            'badge'          => 'nullable|string|max:100',
            'original_price' => 'required|numeric|min:0',
            'sale_price'     => 'required|numeric|min:0',
            'timer_hours'    => 'nullable|integer|min:1',
            'description'    => 'nullable|string',
            'colors'         => 'nullable|array',
            'image_urls'     => 'nullable|array',
            'combos'         => 'nullable|array',
        ], [
            'name.required'           => 'প্রোডাক্ট বা ল্যান্ডিং পেজের নাম প্রদান করুন',
            'slug.unique'             => 'এই স্লাগ (URL) দিয়ে ইতিমধ্যে একটি ল্যান্ডিং পেজ তৈরি করা আছে',
            'original_price.required' => 'রেগুলার মূল্য প্রদান করুন',
            'sale_price.required'     => 'বিক্রয় মূল্য প্রদান করুন',
        ]);

        try {
            DB::beginTransaction();

            $slug = !empty($validated['slug'])
                ? Str::slug($validated['slug'])
                : Str::slug($validated['name']);

            $originalSlug = $slug;
            $count = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = "{$originalSlug}-" . $count++;
            }

            $product = Product::create([
                'name'             => $validated['name'],
                'slug'             => $slug,
                'badge'            => $validated['badge'] ?? '৪০% মেগা ছাড়',
                'original_price'   => $validated['original_price'],
                'sale_price'       => $validated['sale_price'],
                'rating'           => 4.9,
                'reviews_count'    => rand(120, 450),
                'stock_percentage' => rand(65, 85),
                'timer_hours'      => $validated['timer_hours'] ?? 6,
                'description'      => $validated['description'] ?? null,
                'is_active'        => true,
            ]);

            $colors = $request->input('colors', []);
            $imageUrls = $request->input('image_urls', []);

            if (!empty($colors)) {
                foreach ($colors as $idx => $colorName) {
                    if (!empty($colorName)) {
                        $imgUrl = !empty($imageUrls[$idx])
                            ? $imageUrls[$idx]
                            : 'https://images.unsplash.com/photo-1542272604-780c96856592?w=800&auto=format&fit=crop&q=80';

                        $product->images()->create([
                            'color_name' => $colorName,
                            'image_url'  => $imgUrl,
                            'thumb_url'  => $imgUrl,
                            'is_default' => $idx === 0,
                            'sort_order' => $idx + 1,
                        ]);
                    }
                }
            } else {
                $product->images()->create([
                    'color_name' => 'ডিপ ব্লু',
                    'image_url'  => 'https://images.unsplash.com/photo-1542272604-780c96856592?w=800&auto=format&fit=crop&q=80',
                    'thumb_url'  => 'https://images.unsplash.com/photo-1542272604-780c96856592?w=160&auto=format&fit=crop&q=80',
                    'is_default' => true,
                    'sort_order' => 1,
                ]);
            }

            $combos = $request->input('combos', []);
            if (!empty($combos)) {
                foreach ($combos as $idx => $c) {
                    if (!empty($c['name'])) {
                        $product->combos()->create([
                            'name'             => $c['name'],
                            'package_key'      => 'combo-' . ($idx + 1),
                            'quantity'         => (int)($c['quantity'] ?? ($idx + 1)),
                            'original_price'   => (float)($c['original_price'] ?? ($product->original_price * ($idx + 1))),
                            'sale_price'       => (float)($c['sale_price'] ?? ($product->sale_price * ($idx + 1))),
                            'badge'            => $c['badge'] ?? null,
                            'gift_text'        => $c['gift_text'] ?? null,
                            'is_free_delivery' => !empty($c['is_free_delivery']),
                            'is_default'       => $idx === 1,
                            'sort_order'       => $idx + 1,
                        ]);
                    }
                }
            } else {
                $product->combos()->createMany([
                    [
                        'name'             => '১ পিস ট্রায়াল প্যাক',
                        'package_key'      => 'single',
                        'quantity'         => 1,
                        'original_price'   => $product->original_price,
                        'sale_price'       => $product->sale_price,
                        'badge'            => 'স্ট্যান্ডার্ড',
                        'gift_text'        => null,
                        'is_free_delivery' => false,
                        'is_default'       => false,
                        'sort_order'       => 1,
                    ],
                    [
                        'name'             => '২ পিস মেগা সেভার কম্বো',
                        'package_key'      => 'combo-2',
                        'quantity'         => 2,
                        'original_price'   => $product->original_price * 2,
                        'sale_price'       => ($product->sale_price * 2) - 200,
                        'badge'            => 'সবচেয়ে জনপ্রিয় 🔥',
                        'gift_text'        => 'ফ্রি হোম ডেলিভারি',
                        'is_free_delivery' => true,
                        'is_default'       => true,
                        'sort_order'       => 2,
                    ],
                    [
                        'name'             => '৩ পিস আল্টিমেট কম্বো',
                        'package_key'      => 'combo-3',
                        'quantity'         => 3,
                        'original_price'   => $product->original_price * 3,
                        'sale_price'       => ($product->sale_price * 3) - 600,
                        'badge'            => 'মেগা অফার',
                        'gift_text'        => '+ ১টি উপহার একদম ফ্রি',
                        'is_free_delivery' => true,
                        'is_default'       => false,
                        'sort_order'       => 3,
                    ],
                ]);
            }

            DB::commit();

            return redirect()->route('admin.landingpage.index')
                ->with('success', "নতুন ল্যান্ডিং পেজ '{$product->name}' সফলভাবে তৈরি ও প্রকাশিত হয়েছে!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'ল্যান্ডিং পেজ তৈরিতে সমস্যা হয়েছে: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle active/published status of a landing page.
     */
    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        $statusText = $product->is_active ? 'সক্রিয় (Published)' : 'নিষ্ক্রিয় (Draft)';
        return redirect()->back()->with('success', "'{$product->name}' পেজটি এখন {$statusText} হিসেবে সংরক্ষিত।");
    }

    /**
     * Duplicate an existing landing page with its images and combos in 1-click.
     */
    public function duplicate($id)
    {
        try {
            DB::beginTransaction();

            $original = Product::with(['images', 'combos', 'features'])->findOrFail($id);

            $newSlug = $original->slug . '-copy';
            $count = 1;
            while (Product::where('slug', $newSlug)->exists()) {
                $newSlug = "{$original->slug}-copy-{$count}";
                $count++;
            }

            $newProduct = $original->replicate();
            $newProduct->name = $original->name . ' (কপি)';
            $newProduct->slug = $newSlug;
            $newProduct->is_active = true;
            $newProduct->save();

            // Clone images
            foreach ($original->images as $img) {
                $newImg = $img->replicate();
                $newImg->product_id = $newProduct->id;
                $newImg->save();
            }

            // Clone combos
            foreach ($original->combos as $combo) {
                $newCombo = $combo->replicate();
                $newCombo->product_id = $newProduct->id;
                $newCombo->save();
            }

            // Clone features
            foreach ($original->features as $feat) {
                $newFeat = $feat->replicate();
                $newFeat->product_id = $newProduct->id;
                $newFeat->save();
            }

            DB::commit();

            return redirect()->route('admin.landingpage.index')
                ->with('success', "'{$original->name}' পেজটি সফলভাবে ডুপ্লিকেট করা হয়েছে! নতুন URL: /landingpage/{$newProduct->slug}");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'ডুপ্লিকেট করতে সমস্যা হয়েছে: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete a landing page.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.landingpage.index')
            ->with('success', "'{$name}' ল্যান্ডিং পেজটি মুছে ফেলা হয়েছে।");
    }
}
