<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display customer list page.
     */
    public function index()
    {
        return view('admin.customers');
    }
}
