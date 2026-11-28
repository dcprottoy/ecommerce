<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Admin\OrgSetup;
use App\Models\Admin\Banner;
use Illuminate\Http\Request;
use Throwable;

class WebsiteController extends Controller
{
    /**
     * Display the website / e-commerce homepage.
     */
    public function index()
    {
        $orgSetup = null;
        $banners = collect();

        try {
            $orgSetup = OrgSetup::first();
        } catch (Throwable $e) {
            // Fallback gracefully if database or table is inaccessible
        }

        try {
            $banners = Banner::where('status', 1)->orderBy('sort_order')->orderByDesc('id')->get();
        } catch (Throwable $e) {
            // Fallback gracefully
        }

        return view('website.index', compact('orgSetup', 'banners'));
    }
}
