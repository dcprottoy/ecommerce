@extends('admin.layouts.body')

@section('page_title', 'নতুন ব্যানার তৈরি')

@section('content')
<div class="page-content" id="page-banner-create">
  
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-plus-circle text-primary me-2"></i>নতুন স্লাইডার ব্যানার যোগ করুন</h4>
      <p class="text-muted small mb-0">মার্কেটিং &rarr; ব্যানার স্লাইডার &rarr; নতুন ব্যানার</p>
    </div>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i>তালিকায় ফিরে যান
    </a>
  </div>

  @if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
      <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> অনুগ্রহ করে নিচের ভুলগুলো সংশোধন করুন:</div>
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="card-panel">
        <div class="panel-header border-bottom pb-3 mb-4">
          <div class="panel-title fs-5"><i class="fas fa-images text-primary me-2"></i>ব্যানার কনফিগারেশন ফর্ম</div>
        </div>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="row g-4">
            
            <!-- Title & Highlight -->
            <div class="col-md-7">
              <label class="form-label fw-bold text-dark">মূল শিরোনাম (Title) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="title" 
                class="form-control @error('title') is-invalid @enderror" 
                placeholder="যেমন: Ultra 9 Max Smartwatch, ৪-ওয়ে সুপার স্ট্রেচ জিন্স" 
                value="{{ old('title') }}" 
                required
              >
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-5">
              <label class="form-label fw-bold text-dark">হাইলাইট টেক্সট (Highlight Text)</label>
              <input 
                type="text" 
                name="title_highlight" 
                class="form-control @error('title_highlight') is-invalid @enderror" 
                placeholder="যেমন: ৭টি স্ট্র্যাপ সহ মেগা কম্বো!" 
                value="{{ old('title_highlight') }}"
              >
              @error('title_highlight')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Subtitle -->
            <div class="col-12">
              <label class="form-label fw-bold text-dark">বিস্তারিত বিবরণ / সাবটাইটেল (Subtitle / Description)</label>
              <textarea 
                name="subtitle" 
                rows="2" 
                class="form-control @error('subtitle') is-invalid @enderror" 
                placeholder="যেমন: ২.২ ইঞ্চি এইচডি AMOLED ডিসপ্লে, ব্লুটুথ কলিং ও দীর্ঘ ব্যাটারি ব্যাকআপ। ৫০% ছাড়ে সীমিত স্টক!"
              >{{ old('subtitle') }}</textarea>
              @error('subtitle')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Badge, Offer Price, Regular Price, Discount -->
            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">ব্যাজ ট্যাগ (Badge Tag)</label>
              <input 
                type="text" 
                name="badge" 
                class="form-control" 
                placeholder="যেমন: মেগা উইকলি ডিল" 
                value="{{ old('badge') }}"
              >
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">অফার মূল্য (Offer Price)</label>
              <input 
                type="text" 
                name="offer_price" 
                class="form-control" 
                placeholder="যেমন: ৳ ১,৬৯০" 
                value="{{ old('offer_price') }}"
              >
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">নিয়মিত মূল্য (Regular Price)</label>
              <input 
                type="text" 
                name="regular_price" 
                class="form-control" 
                placeholder="যেমন: ৳ ৩,২০০" 
                value="{{ old('regular_price') }}"
              >
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">ছাড় ট্যাগ (Discount Tag)</label>
              <input 
                type="text" 
                name="discount_tag" 
                class="form-control" 
                placeholder="যেমন: ৫০% ছাড়" 
                value="{{ old('discount_tag') }}"
              >
            </div>

            <!-- Button Text & URL -->
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">বাটন টেক্সট (Button Text)</label>
              <input 
                type="text" 
                name="btn_text" 
                class="form-control" 
                placeholder="যেমন: অফারটি দেখুন, এখনই কিনুন" 
                value="{{ old('btn_text', 'অফারটি দেখুন') }}"
              >
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">বাটন লিংক / রিডাইরেক্ট URL (Button URL)</label>
              <input 
                type="text" 
                name="btn_url" 
                class="form-control" 
                placeholder="যেমন: /landingpage/jeans অথবা পণ্য লিংক" 
                value="{{ old('btn_url', '/landingpage/jeans') }}"
              >
            </div>

            <!-- Image Upload and Image URL Option -->
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">ব্যানার ছবি আপলোড (Upload File)</label>
              <input 
                type="file" 
                name="image_file" 
                id="image_file" 
                class="form-control @error('image_file') is-invalid @enderror" 
                accept="image/*"
              >
              <span class="text-muted small">সরাসরি কম্পিউটার থেকে ছবি আপলোড করুন (JPG, PNG, WebP)</span>
              @error('image_file')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">অথবা ছবির অনলাইন URL (Online Image URL)</label>
              <input 
                type="url" 
                name="image_url" 
                class="form-control" 
                placeholder="https://images.unsplash.com/..." 
                value="{{ old('image_url') }}"
              >
              <span class="text-muted small">অনলাইন ইমেজ লিংক দিতে চাইলে এখানে দিন</span>
            </div>

            <!-- Theme / Background Style & Sort Order -->
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">ব্যাকগ্রাউন্ড থিম (Background Style)</label>
              <select name="bg_color" class="form-select">
                <option value="slide-bg-dark" {{ old('bg_color') == 'slide-bg-dark' ? 'selected' : '' }}>ডার্ক ব্ল্যাক থিম (slide-bg-dark)</option>
                <option value="slide-bg-indigo" {{ old('bg_color') == 'slide-bg-indigo' ? 'selected' : '' }}>ইন্ডিগো / ব্লু থিম (slide-bg-indigo)</option>
                <option value="slide-bg-emerald" {{ old('bg_color') == 'slide-bg-emerald' ? 'selected' : '' }}>এমেরাল্ড গ্রিন থিম (slide-bg-emerald)</option>
                <option value="slide-bg-rose" {{ old('bg_color') == 'slide-bg-rose' ? 'selected' : '' }}>রোজ রেড থিম (slide-bg-rose)</option>
                <option value="slide-bg-amber" {{ old('bg_color') == 'slide-bg-amber' ? 'selected' : '' }}>অ্যাম্বার গোল্ড থিম (slide-bg-amber)</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">প্রদর্শনের ক্রম (Sort Order)</label>
              <input 
                type="number" 
                name="sort_order" 
                class="form-control font-monospace" 
                value="{{ old('sort_order', 1) }}" 
                min="0"
              >
            </div>

            <div class="col-md-3 d-flex align-items-center pt-md-4">
              <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" value="1" checked>
                <label class="form-check-label fs-6 fw-bold text-dark" for="statusSwitch">সক্রিয় (Active)</label>
              </div>
            </div>

            <div class="col-12 text-end pt-3 border-top">
              <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary me-2">বাতিল</a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i>সংরক্ষণ করুন
              </button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
