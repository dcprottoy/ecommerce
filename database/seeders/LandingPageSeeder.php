<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductCombo;
use App\Models\ProductFeature;
use App\Models\Review;
use App\Models\Faq;

class LandingPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $product = Product::firstOrCreate(
            ['slug' => 'premium-4-way-stretch-denim-jeans'],
            [
                'name' => 'প্রিমিয়াম এক্সপোর্ট কোয়ালিটি ৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স',
                'badge' => '৪০% মেগা ছাড়',
                'original_price' => 2500,
                'sale_price' => 1850,
                'rating' => 4.9,
                'reviews_count' => 2350,
                'stock_percentage' => 74,
                'timer_hours' => 6,
                'description' => 'নরম, আরামদায়ক ও ১০০% কালার গ্যারান্টিযুক্ত ডেনিম ফেব্রিক।',
                'is_active' => true,
            ]
        );

        // Product Images / Color variants
        if ($product->images()->count() === 0) {
            $images = [
                [
                    'color_name' => 'ডিপ ইন্ডিগো ব্লু',
                    'image_url' => 'https://images.unsplash.com/photo-1542272604-780c96856592?w=800&auto=format&fit=crop&q=80',
                    'thumb_url' => 'https://images.unsplash.com/photo-1542272604-780c96856592?w=160&auto=format&fit=crop&q=80',
                    'is_default' => true,
                    'sort_order' => 1,
                ],
                [
                    'color_name' => 'জেট ব্ল্যাক',
                    'image_url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&auto=format&fit=crop&q=80',
                    'thumb_url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=160&auto=format&fit=crop&q=80',
                    'is_default' => false,
                    'sort_order' => 2,
                ],
                [
                    'color_name' => 'লাইট স্কাই ব্লু',
                    'image_url' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?w=800&auto=format&fit=crop&q=80',
                    'thumb_url' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?w=160&auto=format&fit=crop&q=80',
                    'is_default' => false,
                    'sort_order' => 3,
                ],
                [
                    'color_name' => 'চারকোল গ্রে',
                    'image_url' => 'https://images.unsplash.com/photo-1584370848010-d7fe6bc767ec?w=800&auto=format&fit=crop&q=80',
                    'thumb_url' => 'https://images.unsplash.com/photo-1584370848010-d7fe6bc767ec?w=160&auto=format&fit=crop&q=80',
                    'is_default' => false,
                    'sort_order' => 4,
                ],
                [
                    'color_name' => 'ফেব্রিক ও সেলাই ফিনিশিং',
                    'image_url' => 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=800&auto=format&fit=crop&q=80',
                    'thumb_url' => 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=160&auto=format&fit=crop&q=80',
                    'is_default' => false,
                    'sort_order' => 5,
                ],
            ];
            foreach ($images as $img) {
                $product->images()->create($img);
            }
        }

        // Combos
        if ($product->combos()->count() === 0) {
            $combos = [
                [
                    'name' => '১ পিস জিন্স প্যান্ট',
                    'package_key' => 'single',
                    'quantity' => 1,
                    'original_price' => 2500,
                    'sale_price' => 1850,
                    'badge' => 'স্ট্যান্ডার্ড',
                    'gift_text' => null,
                    'is_free_delivery' => false,
                    'is_default' => false,
                    'sort_order' => 1,
                ],
                [
                    'name' => '২ পিস সেভার কম্বো',
                    'package_key' => 'combo-2',
                    'quantity' => 2,
                    'original_price' => 5000,
                    'sale_price' => 3500,
                    'badge' => 'সবচেয়ে জনপ্রিয়',
                    'gift_text' => 'ফ্রি হোম ডেলিভারি',
                    'is_free_delivery' => true,
                    'is_default' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => '৩ পিস আল্টিমেট কম্বো',
                    'package_key' => 'combo-3',
                    'quantity' => 3,
                    'original_price' => 7500,
                    'sale_price' => 4950,
                    'badge' => 'মেগা অফার',
                    'gift_text' => '+ ১টি লেদার বেল্ট একদম ফ্রি',
                    'is_free_delivery' => true,
                    'is_default' => false,
                    'sort_order' => 3,
                ],
            ];
            foreach ($combos as $combo) {
                $product->combos()->create($combo);
            }
        }

        // Features
        if ($product->features()->count() === 0) {
            $features = [
                [
                    'icon' => 'fas fa-arrows-alt',
                    'title' => '৪-ওয়ে সুপার স্ট্রেচেবল',
                    'description' => 'যেকোনো দিকে সহজে প্রসারিত হয়, বসতে বা উঠতে কোনো অস্বস্তি নেই।',
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'fas fa-feather-pointed',
                    'title' => '১০০% কম্ফোর্ট কটন টুইল',
                    'description' => 'সারাদিন পরে থাকলেও শরীর ঘামবে না বা চুলকানি হবে না।',
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'fas fa-palette',
                    'title' => 'লং-লাস্টিং কালার ফিনিশ',
                    'description' => '৫০+ ওয়াশের পরেও কালার উজ্জ্বল ও নতুন থাকবে।',
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'fas fa-shield-halved',
                    'title' => 'অরিজিনাল হেভি ডিউটি YKK চেইন',
                    'description' => 'মজবুত ব্রাস বাটন ও দীর্ঘস্থায়ী টেকসই জিপার।',
                    'sort_order' => 4,
                ],
            ];
            foreach ($features as $f) {
                $product->features()->create($f);
            }
        }

        // Reviews
        if ($product->reviews()->count() === 0) {
            $reviews = [
                [
                    'customer_name' => 'তানভীর আহমেদ',
                    'location' => 'উত্তরা, ঢাকা',
                    'rating' => 5,
                    'date_text' => 'গতকাল',
                    'comment' => 'কাপড়ের স্ট্রেচ আর ফিনিশিং এক কথায় অসাধারণ। ঢাকার মধ্যে মাত্র ১ দিনেই ডেলিভারি পেয়েছি। হাইলি রিকমেন্ডেড!',
                    'sort_order' => 1,
                ],
                [
                    'customer_name' => 'রাহেলা বেগম',
                    'location' => 'চট্টগ্রাম সদর',
                    'rating' => 5,
                    'date_text' => '৩ দিন আগে',
                    'comment' => 'স্বামীর জন্য ৩ পিস কম্বো নিয়েছিলাম, সাথে বেল্টটাও পেয়েছে। উনি সাইজ আর কোয়ালিটি দেখে খুব খুশি হয়েছেন।',
                    'sort_order' => 2,
                ],
                [
                    'customer_name' => 'মাহমুদুল হাসান',
                    'location' => 'সিলেট সদর',
                    'rating' => 5,
                    'date_text' => '৫ দিন আগে',
                    'comment' => 'আগে অনলাইনে কাপড় কিনতে ভয় পেতাম। কিন্তু ডেলিভারি ম্যানের সামনে চেক করে পেমেন্ট করার সুযোগ থাকায় কোনো রিস্ক ছিল না।',
                    'sort_order' => 3,
                ],
            ];
            foreach ($reviews as $rev) {
                $product->reviews()->create($rev);
            }
        }

        // FAQs
        if (Faq::count() === 0) {
            $faqs = [
                [
                    'question' => 'আমি কীভাবে সঠিক সাইজ নিশ্চিত হব?',
                    'answer' => 'আমাদের সাইজ আন্তর্জাতিক মান অনুযায়ী তৈরি। আপনার রেগুলার কোমরের ইঞ্চি সাইজ অনুযায়ী অর্ডার করুন (২৮ থেকে ৩৮ পর্যন্ত)। সাইজ চার্ট থেকেও মেপে নিতে পারেন।',
                    'sort_order' => 1,
                ],
                [
                    'question' => 'ডেলিভারির সময় চেক করে টাকা দেওয়া যাবে কি?',
                    'answer' => 'হ্যাঁ, সম্পূর্ণ ক্যাশ অন ডেলিভারি। ডেলিভারি ম্যানের সামনে পণ্য দেখে নিশ্চিত হয়ে মূল্য পরিশোধ করবেন।',
                    'sort_order' => 2,
                ],
                [
                    'question' => 'সাইজ না মিললে এক্সচেঞ্জ করার সুযোগ আছে কি?',
                    'answer' => 'অবশ্যই! পণ্য পাওয়ার পর যদি সাইজে সমস্যা হয়, আমাদের হটলাইনে জানালে দ্রুত ফ্রি সাইজ এক্সচেঞ্জ সুবিধা দেওয়া হবে।',
                    'sort_order' => 3,
                ],
                [
                    'question' => 'ডেলিভারি পেতে কতদিন সময় লাগবে?',
                    'answer' => 'ঢাকার ভিতরে ২৪ থেকে ৪৮ ঘণ্টার মধ্যে এবং ঢাকার বাইরে ২ থেকে ৩ কার্যদিবসের মধ্যে হোম ডেলিভারি পৌঁছে যাবে।',
                    'sort_order' => 4,
                ],
            ];
            foreach ($faqs as $faq) {
                Faq::create($faq);
            }
        }

        // Initial Demo Orders
        if (\App\Models\Order::count() === 0) {
            $demoOrders = [
                [
                    'order_number'     => 'DC-1084',
                    'customer_name'    => 'রাহেলা বেগম',
                    'customer_phone'   => '01811234501',
                    'delivery_address' => 'বাসা ১২, রোড ৩, ধানমন্ডি, ঢাকা',
                    'delivery_zone'    => 'inside_dhaka',
                    'delivery_charge'  => 60.00,
                    'subtotal'         => 1850.00,
                    'total_amount'     => 1910.00,
                    'package_name'     => '১ পিস জিন্স প্যান্ট',
                    'status'           => 'pending',
                    'items'            => [
                        ['size' => '৩২', 'color' => 'জেট ব্ল্যাক', 'price' => 1850.00]
                    ]
                ],
                [
                    'order_number'     => 'DC-1083',
                    'customer_name'    => 'তানভীর আহমেদ',
                    'customer_phone'   => '01711234567',
                    'delivery_address' => 'বাড়ি ৪৫, আগ্রাবাদ, চট্টগ্রাম',
                    'delivery_zone'    => 'outside_dhaka',
                    'delivery_charge'  => 0.00,
                    'subtotal'         => 4950.00,
                    'total_amount'     => 4950.00,
                    'package_name'     => '৩ পিস আল্টিমেট কম্বো',
                    'status'           => 'shipped',
                    'items'            => [
                        ['size' => '৩৪', 'color' => 'ডিপ ইন্ডিগো ব্লু', 'price' => 1650.00],
                        ['size' => '৩৪', 'color' => 'জেট ব্ল্যাক', 'price' => 1650.00],
                        ['size' => '৩৪', 'color' => 'চারকোল গ্রে', 'price' => 1650.00],
                    ]
                ],
                [
                    'order_number'     => 'DC-1082',
                    'customer_name'    => 'সাবরিনা ইসলাম',
                    'customer_phone'   => '01611567890',
                    'delivery_address' => 'উপশহর, রাজশাহী',
                    'delivery_zone'    => 'outside_dhaka',
                    'delivery_charge'  => 0.00,
                    'subtotal'         => 3500.00,
                    'total_amount'     => 3500.00,
                    'package_name'     => '২ পিস সেভার কম্বো',
                    'status'           => 'delivered',
                    'items'            => [
                        ['size' => '২৮', 'color' => 'লাইট স্কাই ব্লু', 'price' => 1750.00],
                        ['size' => '২৮', 'color' => 'জেট ব্ল্যাক', 'price' => 1750.00],
                    ]
                ],
            ];

            foreach ($demoOrders as $oData) {
                $items = $oData['items'];
                unset($oData['items']);
                $order = \App\Models\Order::create($oData);
                foreach ($items as $item) {
                    \App\Models\OrderItem::create([
                        'order_id'     => $order->id,
                        'product_name' => '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স',
                        'size'         => $item['size'],
                        'color'        => $item['color'],
                        'quantity'     => 1,
                        'unit_price'   => $item['price'],
                    ]);
                }
            }
        }
    }
}
