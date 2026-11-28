@extends('admin.layouts.body')

@section('page_title', 'নতুন প্রোডাক্ট কালার তৈরি')

@section('content')
<div class="page-content" id="page-product-color-create">
  
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-plus-circle text-primary me-2"></i>নতুন প্রোডাক্ট কালার যোগ করুন</h4>
      <p class="text-muted small mb-0">সেটিংস &rarr; কালার ম্যানেজমেন্ট &rarr; নতুন কালার</p>
    </div>
    <a href="{{ route('admin.product-colors.index') }}" class="btn btn-sm btn-outline-secondary">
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
        <div class="panel-header border-bottom pb-3 mb-4">
          <div class="panel-title fs-5"><i class="fas fa-palette text-primary me-2"></i>কালার তথ্য ফর্ম</div>
        </div>

        <form action="{{ route('admin.product-colors.store') }}" method="POST">
          @csrf

          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">কালারের নাম (English) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_eng" 
                class="form-control @error('name_eng') is-invalid @enderror" 
                placeholder="যেমন: Navy Blue, Deep Red, Olive Green" 
                value="{{ old('name_eng') }}" 
                required
              >
              @error('name_eng')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">কালারের নাম (বাংলা) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_bang" 
                class="form-control @error('name_bang') is-invalid @enderror" 
                placeholder="যেমন: নেভি ব্লু, গাঢ় লাল, অলিভ গ্রিন" 
                value="{{ old('name_bang') }}" 
                required
              >
              @error('name_bang')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <label class="form-label fw-bold text-dark">কালার কোড (HEX Code)</label>
              <div class="input-group">
                <input type="color" id="color_picker" class="form-control form-control-color" value="{{ old('color_code', '#000000') }}" title="পছন্দের কালার বাছাই করুন">
                <input 
                  type="text" 
                  name="color_code" 
                  id="color_code" 
                  class="form-control font-monospace @error('color_code') is-invalid @enderror" 
                  placeholder="#000000" 
                  value="{{ old('color_code', '#000000') }}"
                >
              </div>
              <span class="text-muted small">রং বাছাই করতে পাশের কালার পিকারে ক্লিক করুন অথবা সরাসরি হেক্স কোড (যেমন: #1E3A8A) লিখুন।</span>
              @error('color_code')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <div class="p-3 rounded-3 bg-light border small text-muted">
                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                  <i class="fas fa-shield-alt"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                </div>
                <div>• <strong>created_by:</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }}</div>
                <div>• <strong>updated_by:</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }}</div>
                <div>• <strong>date (timestamp):</strong> বর্তমান রিয়েল-টাইম টাইমস্ট্যাম্প মডেল থেকে অটো-ইনসার্ট হবে।</div>
              </div>
            </div>

            <div class="col-12 text-end pt-3 border-top">
              <a href="{{ route('admin.product-colors.index') }}" class="btn btn-secondary me-2">বাতিল</a>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('color_picker');
    const input = document.getElementById('color_code');

    picker.addEventListener('input', function() {
        input.value = this.value;
    });

    input.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
        }
    });
});
</script>
@endsection
