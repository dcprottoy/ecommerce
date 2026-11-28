@extends('admin.layouts.body')

@section('page_title', 'ব্যানার সম্পাদনা (#' . $banner->id . ')')

@section('content')
<div class="page-content" id="page-banner-edit">
  
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-edit text-primary me-2"></i>ব্যানার সম্পাদনা করুন (#{{ $banner->id }})</h4>
      <p class="text-muted small mb-0">মার্কেটিং &rarr; ব্যানার স্লাইডার &rarr; সম্পাদনা</p>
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
        <div class="panel-header border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
          <div class="panel-title fs-5"><i class="fas fa-images text-primary me-2"></i>ব্যানার তথ্য আপডেট</div>
          <span class="badge bg-secondary font-monospace">ID #{{ $banner->id }}</span>
        </div>

        <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="row g-4">
            
            <!-- Title & Highlight -->
            <div class="col-md-7">
              <label class="form-label fw-bold text-dark">মূল শিরোনাম (Title) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="title" 
                class="form-control @error('title') is-invalid @enderror" 
                value="{{ old('title', $banner->title) }}" 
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
                value="{{ old('title_highlight', $banner->title_highlight) }}"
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
              >{{ old('subtitle', $banner->subtitle) }}</textarea>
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
                value="{{ old('badge', $banner->badge) }}"
              >
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">অফার মূল্য (Offer Price)</label>
              <input 
                type="text" 
                name="offer_price" 
                class="form-control" 
                value="{{ old('offer_price', $banner->offer_price) }}"
              >
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">নিয়মিত মূল্য (Regular Price)</label>
              <input 
                type="text" 
                name="regular_price" 
                class="form-control" 
                value="{{ old('regular_price', $banner->regular_price) }}"
              >
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">ছাড় ট্যাগ (Discount Tag)</label>
              <input 
                type="text" 
                name="discount_tag" 
                class="form-control" 
                value="{{ old('discount_tag', $banner->discount_tag) }}"
              >
            </div>

            <!-- Button Text & URL -->
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">বাটন টেক্সট (Button Text)</label>
              <input 
                type="text" 
                name="btn_text" 
                class="form-control" 
                value="{{ old('btn_text', $banner->btn_text) }}"
              >
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">বাটন লিংক / রিডাইরেক্ট URL (Button URL)</label>
              <input 
                type="text" 
                name="btn_url" 
                class="form-control" 
                value="{{ old('btn_url', $banner->btn_url) }}"
              >
            </div>

            <!-- Current Image Preview -->
            @if($banner->image)
              <div class="col-12">
                <label class="form-label fw-bold text-dark">বর্তমান ছবি (Current Image)</label>
                <div class="d-flex align-items-center gap-3 p-2 bg-light rounded border">
                  <img src="{{ $banner->image_url }}" alt="Current Banner" style="max-height: 80px; max-width: 150px;" class="rounded border object-fit-cover shadow-xs">
                  <div class="small text-muted">
                    <span>বর্তমান ফাইল বা লিংক: <strong class="text-break">{{ $banner->image }}</strong></span><br>
                    <span>নতুন ছবি আপলোড করলে বা লিংক দিলে এটি প্রতিস্থাপিত হবে।</span>
                  </div>
                </div>
              </div>
            @endif

            <!-- Image Upload and Image URL Option -->
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">নতুন ব্যানার ছবি আপলোড (Upload File)</label>
              <input 
                type="file" 
                name="image_file" 
                id="image_file" 
                class="form-control @error('image_file') is-invalid @enderror" 
                accept="image/*"
              >
              <span class="text-muted small">পরিবর্তন করতে চাইলে নতুন ফাইল আপলোড করুন</span>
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
                placeholder="https://..." 
                value="{{ old('image_url', str_starts_with($banner->image ?? '', 'http') ? $banner->image : '') }}"
              >
            </div>

            <!-- Theme / Background Style & Sort Order -->
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">ব্যাকগ্রাউন্ড থিম (Background Style)</label>
              <select name="bg_color" class="form-select">
                <option value="slide-bg-dark" {{ old('bg_color', $banner->bg_color) == 'slide-bg-dark' ? 'selected' : '' }}>ডার্ক ব্ল্যাক থিম (slide-bg-dark)</option>
                <option value="slide-bg-indigo" {{ old('bg_color', $banner->bg_color) == 'slide-bg-indigo' ? 'selected' : '' }}>ইন্ডিগো / ব্লু থিম (slide-bg-indigo)</option>
                <option value="slide-bg-emerald" {{ old('bg_color', $banner->bg_color) == 'slide-bg-emerald' ? 'selected' : '' }}>এমেরাল্ড গ্রিন থিম (slide-bg-emerald)</option>
                <option value="slide-bg-rose" {{ old('bg_color', $banner->bg_color) == 'slide-bg-rose' ? 'selected' : '' }}>রোজ রেড থিম (slide-bg-rose)</option>
                <option value="slide-bg-amber" {{ old('bg_color', $banner->bg_color) == 'slide-bg-amber' ? 'selected' : '' }}>অ্যাম্বার গোল্ড থিম (slide-bg-amber)</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold text-dark">প্রদর্শনের ক্রম (Sort Order)</label>
              <input 
                type="number" 
                name="sort_order" 
                class="form-control font-monospace" 
                value="{{ old('sort_order', $banner->sort_order) }}" 
                min="0"
              >
            </div>

            <div class="col-md-3 d-flex align-items-center pt-md-4">
              <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" value="1" {{ $banner->status ? 'checked' : '' }}>
                <label class="form-check-label fs-6 fw-bold text-dark" for="statusSwitch">সক্রিয় (Active)</label>
              </div>
            </div>

            <div class="col-12">
              <div class="p-3 rounded-3 bg-light border small text-muted">
                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                  <i class="fas fa-shield-alt"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                </div>
                <div>• <strong>মূল নির্মাতা (created_by):</strong> {{ $banner->creator->name ?? 'System' }}</div>
                <div>• <strong>আপডেটকারী (updated_by):</strong> {{ Auth::user()->name ?? 'বর্তমান লগইনকৃত ইউজার' }}</div>
                <div>• <strong>তৈরির তারিখ (date):</strong> {{ $banner->date ? \Carbon\Carbon::parse($banner->date)->format('d M, Y h:i:s A') : 'N/A' }}</div>
              </div>
            </div>

            <div class="col-12 text-end pt-3 border-top">
              <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary me-2">বাতিল</a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i>আপডেট করুন
              </button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
