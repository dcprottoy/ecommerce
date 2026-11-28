@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট কালার এডিট (#'.$color->id.')')

@section('content')
<div class="page-content" id="page-product-color-edit">
  
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-edit text-primary me-2"></i>প্রোডাক্ট কালার এডিট করুন (#{{ $color->id }})</h4>
      <p class="text-muted small mb-0">সেটিংস &rarr; কালার ম্যানেজমেন্ট &rarr; এডিট</p>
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
        <div class="panel-header border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
          <div class="panel-title fs-5"><i class="fas fa-palette text-primary me-2"></i>কালার তথ্য আপডেট</div>
          <span class="badge bg-secondary font-monospace">ID #{{ $color->id }}</span>
        </div>

        <form action="{{ route('admin.product-colors.update', $color->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">কালারের নাম (English) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_eng" 
                class="form-control @error('name_eng') is-invalid @enderror" 
                value="{{ old('name_eng', $color->name_eng) }}" 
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
                value="{{ old('name_bang', $color->name_bang) }}" 
                required
              >
              @error('name_bang')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <label class="form-label fw-bold text-dark">কালার কোড (HEX Code)</label>
              <div class="input-group">
                <input type="color" id="color_picker" class="form-control form-control-color" value="{{ old('color_code', $color->color_code ?? '#000000') }}" title="পছন্দের কালার বাছাই করুন">
                <input 
                  type="text" 
                  name="color_code" 
                  id="color_code" 
                  class="form-control font-monospace @error('color_code') is-invalid @enderror" 
                  value="{{ old('color_code', $color->color_code) }}"
                >
              </div>
              @error('color_code')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <div class="p-3 rounded-3 bg-light border small text-muted">
                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                  <i class="fas fa-shield-alt"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                </div>
                <div>• <strong>মূল নির্মাতা (created_by):</strong> {{ $color->creator->name ?? 'System' }} ({{ $color->creator->email ?? '' }})</div>
                <div>• <strong>আপডেটকারী (updated_by):</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }} (অটোমেটিক আপডেট হবে)</div>
                <div>• <strong>তৈরির তারিখ (date):</strong> {{ $color->date ? \Carbon\Carbon::parse($color->date)->format('d M, Y h:i:s A') : 'N/A' }}</div>
              </div>
            </div>

            <div class="col-12 text-end pt-3 border-top">
              <a href="{{ route('admin.product-colors.index') }}" class="btn btn-secondary me-2">বাতিল</a>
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
