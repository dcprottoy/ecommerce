<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display reports and analytics page.
     */
    public function index()
    {
        return view('admin.reports');
    }
}
