<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Size;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Size::with(['creator', 'updater'])->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_eng', 'like', "%{$search}%")
                  ->orWhere('name_bang', 'like', "%{$search}%")
                  ->orWhere('label', 'like', "%{$search}%")
                  ->orWhere('upper', 'like', "%{$search}%");
            });
        }

        $sizes = $query->paginate(10)->withQueryString();
        $totalSizes = Size::count();

        return view('admin.sizes.index', compact('sizes', 'search', 'totalSizes'));
    }

    public function create()
    {
        return view('admin.sizes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_eng'  => ['required', 'string', 'max:255'],
            'name_bang' => ['required', 'string', 'max:255'],
            'label'     => ['nullable', 'string', 'max:100'],
            'upper'     => ['nullable', 'string', 'max:100'],
        ], [
            'name_eng.required'  => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required' => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        Size::create($validated);

        return redirect()->route('admin.sizes.index')
            ->with('success', 'সাইজ সফলভাবে তৈরি করা হয়েছে!');
    }

    public function show($id)
    {
        return redirect()->route('admin.sizes.edit', $id);
    }

    public function edit($id)
    {
        $size = Size::with(['creator', 'updater'])->findOrFail($id);

        return view('admin.sizes.edit', compact('size'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name_eng'  => ['required', 'string', 'max:255'],
            'name_bang' => ['required', 'string', 'max:255'],
            'label'     => ['nullable', 'string', 'max:100'],
            'upper'     => ['nullable', 'string', 'max:100'],
        ], [
            'name_eng.required'  => 'ইংরেজি নাম লিখুন (English Name required)',
            'name_bang.required' => 'বাংলা নাম লিখুন (Bangla Name required)',
        ]);

        $size = Size::findOrFail($id);
        $size->update($validated);

        return redirect()->route('admin.sizes.index')
            ->with('success', 'সাইজ সফলভাবে আপডেট করা হয়েছে!');
    }

    public function destroy($id)
    {
        $size = Size::findOrFail($id);
        $size->delete();

        return redirect()->route('admin.sizes.index')
            ->with('success', 'সাইজ সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
