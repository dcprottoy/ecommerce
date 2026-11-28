@extends('admin.layouts.body')

@section('page_title', 'সাইজ এডিট (#'.$size->id.')')

@section('content')
<div class="page-content" id="page-size-edit">
  
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-edit text-primary me-2"></i>সাইজ এডিট করুন (#{{ $size->id }})</h4>
      <p class="text-muted small mb-0">সেটিংস &rarr; সাইজ ম্যানেজমেন্ট &rarr; এডিট</p>
    </div>
    <a href="{{ route('admin.sizes.index') }}" class="btn btn-sm btn-outline-secondary">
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
    <div class="col-lg-8">
      <div class="card-panel">
        <div class="panel-header border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
          <div class="panel-title fs-5"><i class="fas fa-ruler-combined text-primary me-2"></i>সাইজ তথ্য আপডেট</div>
          <span class="badge bg-secondary font-monospace">ID #{{ $size->id }}</span>
        </div>

        <form action="{{ route('admin.sizes.update', $size->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">লেবেল / সাইজ কোড (Label) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="label" 
                id="label" 
                class="form-control font-monospace @error('label') is-invalid @enderror" 
                value="{{ old('label', $size->label) }}" 
                required
              >
              <span class="text-muted small">সাইজের মূল সংক্ষিপ্ত কোড (যেমন: XL, 32)</span>
              @error('label')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">আপার / ক্যাটাগরি গ্রুপ (Upper)</label>
              <input 
                type="text" 
                name="upper" 
                id="upper" 
                class="form-control @error('upper') is-invalid @enderror" 
                value="{{ old('upper', $size->upper) }}"
              >
              <span class="text-muted small">ঐচ্ছিক: সাইজের ধরন বা গ্রুপ নির্দেশ করতে পারেন</span>
              @error('upper')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">সাইজের নাম (English) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_eng" 
                class="form-control @error('name_eng') is-invalid @enderror" 
                value="{{ old('name_eng', $size->name_eng) }}" 
                required
              >
              @error('name_eng')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">সাইজের নাম (বাংলা) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_bang" 
                class="form-control @error('name_bang') is-invalid @enderror" 
                value="{{ old('name_bang', $size->name_bang) }}" 
                required
              >
              @error('name_bang')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <div class="p-3 rounded-3 bg-light border small text-muted">
                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                  <i class="fas fa-shield-alt"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                </div>
                <div>• <strong>মূল নির্মাতা (created_by):</strong> {{ $size->creator->name ?? 'System' }} ({{ $size->creator->email ?? '' }})</div>
                <div>• <strong>আপডেটকারী (updated_by):</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }} (অটোমেটিক আপডেট হবে)</div>
                <div>• <strong>তৈরির তারিখ (date):</strong> {{ $size->date ? \Carbon\Carbon::parse($size->date)->format('d M, Y h:i:s A') : 'N/A' }}</div>
              </div>
            </div>

            <div class="col-12 text-end pt-3 border-top">
              <a href="{{ route('admin.sizes.index') }}" class="btn btn-secondary me-2">বাতিল</a>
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
