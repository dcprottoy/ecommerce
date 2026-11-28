<?php

namespace Database\Seeders;

use App\Models\Admin\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Banner::count() == 0) {
            Banner::create([
                'title' => 'Ultra 9 Max Smartwatch',
                'title_highlight' => '৭টি স্ট্র্যাপ সহ মেগা কম্বো!',
                'subtitle' => '২.২ ইঞ্চি এইচডি AMOLED ডিসপ্লে, ব্লুটুথ কলিং ও দীর্ঘ ব্যাটারি ব্যাকআপ। ৫০% ছাড়ে সীমিত স্টক!',
                'badge' => 'মেগা উইকলি ডিল',
                'offer_price' => '৳ ১,৬৯০',
                'regular_price' => '৳ ৩,২০০',
                'discount_tag' => '৫০% ছাড়',
                'btn_text' => 'অফারটি দেখুন',
                'btn_url' => '/landingpage/jeans',
                'image' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=500&auto=format&fit=crop&q=80',
                'bg_color' => 'slide-bg-dark',
                'status' => 1,
                'sort_order' => 1,
            ]);

            Banner::create([
                'title' => '৪-ওয়ে সুপার স্ট্রেচ ডেনিম',
                'title_highlight' => '২ পিস মেগা সেভার কম্বো!',
                'subtitle' => '১০০% কালার গ্যারান্টি, প্রিমিয়াম বায়ো-এনজাইম ওয়াশ ও সাইজ না মিললে ফ্রি এক্সচেঞ্জ।',
                'badge' => '১০০% এক্সপোর্ট কোয়ালিটি',
                'offer_price' => '৳ ১,৭৯০',
                'regular_price' => '৳ ৩,৩০০',
                'discount_tag' => 'প্রতি পিস ৳ ৮৯৫',
                'btn_text' => 'জিন্স কম্বো অর্ডার করুন',
                'btn_url' => '/landingpage/jeans',
                'image' => 'https://images.unsplash.com/photo-1542272604-780c96856592?w=500&auto=format&fit=crop&q=80',
                'bg_color' => 'slide-bg-indigo',
                'status' => 1,
                'sort_order' => 2,
            ]);

            Banner::create([
                'title' => 'ANC নয়েজ ক্যানসেলিং',
                'title_highlight' => 'Pro Wireless Earbuds',
                'subtitle' => 'ডিপ বেস, গেমিং লো-লেটেন্সি মোড এবং ৪০ ঘণ্টা পর্যন্ত টোটাল ব্যাটারি লাইফ।',
                'badge' => 'অরিজিনাল সাউন্ড',
                'offer_price' => '৳ ১,২৯০',
                'regular_price' => '৳ ২,৪০০',
                'discount_tag' => '৪৫% ছাড়',
                'btn_text' => 'এখনই কিনুন',
                'btn_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=500&auto=format&fit=crop&q=80',
                'bg_color' => 'slide-bg-emerald',
                'status' => 1,
                'sort_order' => 3,
            ]);
        }
    }
}
