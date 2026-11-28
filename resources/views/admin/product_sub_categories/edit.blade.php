@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট সাব-ক্যাটাগরি এডিট (#'.$subCategory->id.')')

@section('content')
<div class="page-content" id="page-product-sub-category-edit">
  
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-edit text-primary me-2"></i>প্রোডাক্ট সাব-ক্যাটাগরি এডিট করুন (#{{ $subCategory->id }})</h4>
      <p class="text-muted small mb-0">সেটিংস &rarr; প্রোডাক্ট সাব-ক্যাটাগরি ম্যানেজমেন্ট &rarr; এডিট</p>
    </div>
    <a href="{{ route('admin.product-sub-categories.index') }}" class="btn btn-sm btn-outline-secondary">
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
          <div class="panel-title fs-5"><i class="fas fa-network-wired text-primary me-2"></i>প্রোডাক্ট সাব-ক্যাটাগরি তথ্য আপডেট</div>
          <span class="badge bg-secondary font-monospace">ID #{{ $subCategory->id }}</span>
        </div>

        <form action="{{ route('admin.product-sub-categories.update', $subCategory->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">প্রোডাক্ট টাইপ (Parent Product Type) <span class="text-danger">*</span></label>
              <select name="product_type_id" id="product_type_id" class="form-select @error('product_type_id') is-invalid @enderror" required>
                <option value="">প্রোডাক্ট টাইপ নির্বাচন করুন...</option>
                @foreach($productTypes as $type)
                  <option value="{{ $type->id }}" {{ old('product_type_id', $subCategory->product_type_id) == $type->id ? 'selected' : '' }}>
                    {{ $type->name_eng }} ({{ $type->name_bang }})
                  </option>
                @endforeach
              </select>
              @error('product_type_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">প্রোডাক্ট ক্যাটাগরি (Parent Category) <span class="text-danger">*</span></label>
              <select name="product_category_id" id="product_category_id" class="form-select @error('product_category_id') is-invalid @enderror" required>
                <option value="">-- ক্যাটাগরি নির্বাচন করুন --</option>
                @foreach($productCategories as $category)
                  <option value="{{ $category->id }}" {{ old('product_category_id', $subCategory->product_category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name_eng }} ({{ $category->name_bang }})
                  </option>
                @endforeach
              </select>
              @error('product_category_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">ইংরেজি নাম (Name in English) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_eng" 
                class="form-control @error('name_eng') is-invalid @enderror" 
                value="{{ old('name_eng', $subCategory->name_eng) }}" 
                required
              >
              @error('name_eng')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark">বাংলা নাম (Name in Bangla) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_bang" 
                class="form-control @error('name_bang') is-invalid @enderror" 
                value="{{ old('name_bang', $subCategory->name_bang) }}" 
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
                <div>• <strong>মূল নির্মাতা (created_by):</strong> {{ $subCategory->creator->name ?? 'System' }} ({{ $subCategory->creator->email ?? '' }})</div>
                <div>• <strong>আপডেটকারী (updated_by):</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }} (অটোমেটিক আপডেট হবে)</div>
                <div>• <strong>তৈরির তারিখ (date):</strong> {{ $subCategory->date ? \Carbon\Carbon::parse($subCategory->date)->format('d M, Y h:i:s A') : 'N/A' }}</div>
              </div>
            </div>

            <div class="col-12 text-end pt-3 border-top">
              <a href="{{ route('admin.product-sub-categories.index') }}" class="btn btn-secondary me-2">বাতিল</a>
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
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('product_type_id');
    const categorySelect = document.getElementById('product_category_id');

    typeSelect.addEventListener('change', function () {
        const typeId = this.value;
        categorySelect.innerHTML = '<option value="">-- ক্যাটাগরি লোড হচ্ছে... --</option>';

        if (!typeId) {
            categorySelect.innerHTML = '<option value="">-- প্রথমে টাইপ নির্বাচন করুন --</option>';
            return;
        }

        fetch(`{{ url('admin/api/product-categories-by-type') }}/${typeId}`)
            .then(res => res.json())
            .then(categories => {
                let options = '<option value="">-- ক্যাটাগরি নির্বাচন করুন --</option>';
                categories.forEach(cat => {
                    options += `<option value="${cat.id}">${cat.name_eng} (${cat.name_bang})</option>`;
                });
                categorySelect.innerHTML = options;
            })
            .catch(err => {
                categorySelect.innerHTML = '<option value="">-- ক্যাটাগরি নির্বাচন করুন --</option>';
            });
    });
});
</script>
@endsection
