<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display site settings page.
     */
    public function index()
    {
        return view('admin.settings');
    }
}
