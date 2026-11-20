<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display product management page.
     */
    public function index()
    {
        return view('admin.products');
    }
}
