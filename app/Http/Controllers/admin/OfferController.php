<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    /**
     * Display offers and coupons page.
     */
    public function index()
    {
        return view('admin.offers');
    }
}
