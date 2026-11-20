<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Faq;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Admin\OrgSetup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LandingPageController extends Controller
{
    /**
     * Display the dynamic landing page.
     */
    public function index()
    {
        $product = Product::with(['images', 'combos', 'features', 'reviews'])
            ->where('is_active', true)
            ->first();

        $faqs = Faq::orderBy('sort_order')->get();
        $orgSetup = OrgSetup::first();

        return view('landingpage.layouts.main', compact('product', 'faqs', 'orgSetup'));
    }

    /**
     * Display a specific landing page by slug.
     */
    public function show($slug)
    {
        $product = Product::with(['images', 'combos', 'features', 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();

        $faqs = Faq::orderBy('sort_order')->get();
        $orgSetup = OrgSetup::first();

        return view('landingpage.layouts.main', compact('product', 'faqs', 'orgSetup'));
    }

    /**
     * Handle incoming COD orders from the landing page.
     */
    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => ['required', 'string', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'delivery_address' => 'required|string|max:500',
            'delivery_zone'    => 'required|in:inside_dhaka,outside_dhaka',
            'package_key'      => 'nullable|string',
            'sizes'            => 'nullable|array',
            'colors'           => 'nullable|array',
            'note'             => 'nullable|string|max:500',
        ], [
            'customer_name.required'    => 'আপনার নাম লিখুন',
            'customer_phone.required'   => 'আপনার সঠিক মোবাইল নম্বর দিন',
            'customer_phone.regex'      => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 017XXXXXXXX)',
            'delivery_address.required' => 'ডেলিভারি ঠিকানা প্রদান করুন',
            'delivery_zone.required'    => 'ডেলিভারি এলাকা নির্বাচন করুন',
        ]);

        try {
            DB::beginTransaction();

            $productId = $request->input('product_id');
            $product = null;
            if ($productId) {
                $product = Product::with('combos')->find($productId);
            }
            if (!$product) {
                $product = Product::with('combos')->where('is_active', true)->first();
            }

            // Find selected combo package or default to single pant
            $selectedCombo = null;
            if ($product && !empty($validated['package_key'])) {
                $selectedCombo = $product->combos->firstWhere('package_key', $validated['package_key']);
            }
            if (!$selectedCombo && $product) {
                $selectedCombo = $product->combos->firstWhere('is_default', true) ?? $product->combos->first();
            }

            $quantity = $selectedCombo ? $selectedCombo->quantity : 1;
            $subtotal = $selectedCombo ? $selectedCombo->sale_price : ($product ? $product->sale_price : 1850);
            $packageName = $selectedCombo ? $selectedCombo->name : '১ পিস জিন্স প্যান্ট';

            // Calculate Delivery Charge
            if ($selectedCombo && $selectedCombo->is_free_delivery) {
                $deliveryCharge = 0.00;
            } else {
                $deliveryCharge = ($validated['delivery_zone'] === 'inside_dhaka') ? 60.00 : 120.00;
            }

            $totalAmount = $subtotal + $deliveryCharge;

            // Generate unique Order Number e.g. DC-1085
            $lastOrder = Order::latest('id')->first();
            $nextId = $lastOrder ? ($lastOrder->id + 1085) : 1085;
            $orderNumber = 'DC-' . $nextId;

            // Normalize phone number (keep standard 11 digits)
            $cleanPhone = preg_replace('/[^\d]/', '', $validated['customer_phone']);
            if (strlen($cleanPhone) === 13 && str_starts_with($cleanPhone, '8801')) {
                $cleanPhone = substr($cleanPhone, 2);
            }

            $order = Order::create([
                'product_id'       => $product ? $product->id : null,
                'order_number'     => $orderNumber,
                'customer_name'    => $validated['customer_name'],
                'customer_phone'   => $cleanPhone,
                'delivery_address' => $validated['delivery_address'],
                'delivery_zone'    => $validated['delivery_zone'],
                'delivery_charge'  => $deliveryCharge,
                'subtotal'         => $subtotal,
                'discount'         => 0.00,
                'total_amount'     => $totalAmount,
                'package_name'     => $packageName,
                'status'           => 'pending',
                'note'             => $validated['note'] ?? null,
                'ip_address'       => $request->ip(),
            ]);

            // Save ordered items with selected sizes and colors
            $sizes = $request->input('sizes', []);
            $colors = $request->input('colors', []);
            $productName = $product ? $product->name : '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স';

            for ($i = 0; $i < $quantity; $i++) {
                $size = isset($sizes[$i]) && !empty($sizes[$i]) ? $sizes[$i] : '৩২';
                $color = isset($colors[$i]) && !empty($colors[$i]) ? $colors[$i] : 'ডিপ ইন্ডিগো ব্লু';

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_name' => $productName,
                    'size'         => $size,
                    'color'        => $color,
                    'quantity'     => 1,
                    'unit_price'   => $quantity > 0 ? ($subtotal / $quantity) : $subtotal,
                ]);
            }

            DB::commit();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success'      => true,
                    'message'      => 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে!',
                    'order_number' => $order->order_number,
                    'total_amount' => $order->total_amount,
                    'customer'     => [
                        'name'    => $order->customer_name,
                        'phone'   => $order->customer_phone,
                        'address' => $order->delivery_address,
                    ]
                ]);
            }

            return redirect()->back()->with([
                'order_success' => true,
                'order_number'  => $order->order_number,
                'total_amount'  => $order->total_amount,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order placement failed: ' . $e->getMessage());

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'অর্ডার করতে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।',
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['order_error' => 'অর্ডার করতে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।']);
        }
    }
}
