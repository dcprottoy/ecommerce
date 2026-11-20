<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display inventory & stock page.
     */
    public function index()
    {
        return view('admin.inventory');
    }
}
