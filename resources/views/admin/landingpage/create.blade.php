@extends('admin.layouts.body')

@section('page_title', 'নতুন ল্যান্ডিং পেজ তৈরি করুন')

@section('content')
<div class="page-content" id="page-create-landingpage">

  <!-- Header Banner -->
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1" style="color: var(--denim-dark2);">
        <i class="fas fa-file-circle-plus text-primary me-2"></i>নতুন ল্যান্ডিং পেজ তৈরি করুন
      </h4>
      <p class="text-muted small mb-0">আপনার ক্যাম্পেইনের জন্য হাই-কনভার্টিং ল্যান্ডিং পেজ তৈরি এবং পাবলিশ করুন</p>
    </div>
    <div>
      <a href="{{ route('landingpage.jeans') }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-eye me-1"></i>বর্তমান ল্যান্ডিং পেজ প্রিভিউ
      </a>
    </div>
  </div>

  <!-- Notification Alerts -->
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
      <i class="fas fa-check-circle fs-5 me-2"></i>
      <div>{{ session('success') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
      <div class="d-flex align-items-center mb-1">
        <i class="fas fa-exclamation-triangle fs-5 me-2"></i>
        <strong>ত্রুটিগুলো সমাধান করুন:</strong>
      </div>
      <ul class="mb-0 ps-4 small">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <form action="{{ route('admin.landingpage.store') }}" method="POST">
    @csrf

    <div class="row g-4">
      
      <!-- Left Column: Core Info & Pricing -->
      <div class="col-lg-7">
        <div class="card-panel mb-4">
          <div class="panel-header">
            <div class="panel-title"><i class="fas fa-info-circle me-2"></i>১. মূল তথ্য ও বিবরণ</div>
          </div>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">ল্যান্ডিং পেজ / প্রোডাক্ট টাইটেল <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="যেমন: প্রিমিয়াম এক্সপোর্ট কোয়ালিটি ৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স" value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">কাস্টম URL স্লাগ (ঐচ্ছিক)</label>
              <div class="input-group">
                <span class="input-group-text bg-light small">/landingpage/</span>
                <input type="text" name="slug" class="form-control" placeholder="super-stretch-jeans" value="{{ old('slug') }}">
              </div>
              <div class="form-text small">ফাঁকা রাখলে টাইটেল অনুযায়ী অটোমেটিক তৈরি হবে।</div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">অফার ব্যাজ টেক্সট</label>
              <input type="text" name="badge" class="form-control" placeholder="যেমন: ৪০% মেগা ছাড়" value="{{ old('badge', '৪০% মেগা ছাড়') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">মূল মূল্য / MRP (৳) <span class="text-danger">*</span></label>
              <input type="number" name="original_price" class="form-control" placeholder="2500" value="{{ old('original_price', 2500) }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">অফার বিক্রয় মূল্য (৳) <span class="text-danger">*</span></label>
              <input type="number" name="sale_price" class="form-control" placeholder="1850" value="{{ old('sale_price', 1850) }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">কাউন্টডাউন টাইমার (ঘণ্টা)</label>
              <input type="number" name="timer_hours" class="form-control" value="{{ old('timer_hours', 6) }}" min="1">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold">সাবটাইটেল / প্রোডাক্ট বর্ণনা</label>
              <textarea name="description" class="form-control" rows="3" placeholder="১০০% প্রিমিয়াম কটন ও লাইক্রা ব্লেন্ডেড ডেনিম ফেব্রিক। পরলে মনে হবে যেন শরীরের সাথে মিশে আছে...">{{ old('description') }}</textarea>
            </div>
          </div>
        </div>

        <!-- Combos Configuration Card -->
        <div class="card-panel">
          <div class="panel-header">
            <div class="panel-title"><i class="fas fa-boxes-packing me-2"></i>২. কম্বো বান্ডেল অফার কনফিগারেশন</div>
          </div>

          <!-- Combo 1 -->
          <div class="p-3 bg-light rounded-3 border mb-3">
            <div class="fw-bold mb-2 text-dark"><i class="fas fa-tag text-primary me-1"></i> প্যাকেজ ১ (সিঙ্গেল পিস)</div>
            <div class="row g-2">
              <div class="col-md-6">
                <input type="text" name="combos[0][name]" class="form-control form-control-sm" value="১ পিস জিন্স প্যান্ট" placeholder="প্যাকেজের নাম">
              </div>
              <div class="col-md-3">
                <input type="number" name="combos[0][sale_price]" class="form-control form-control-sm" value="1850" placeholder="বিক্রয় মূল্য">
              </div>
              <div class="col-md-3">
                <input type="number" name="combos[0][original_price]" class="form-control form-control-sm" value="2500" placeholder="মূল মূল্য">
              </div>
              <input type="hidden" name="combos[0][quantity]" value="1">
            </div>
          </div>

          <!-- Combo 2 -->
          <div class="p-3 bg-light rounded-3 border mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="fw-bold text-dark"><i class="fas fa-fire text-danger me-1"></i> প্যাকেজ ২ (২ পিস মেগা সেভার)</div>
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="combos[1][is_free_delivery]" value="1" checked>
                <label class="form-check-label small">ফ্রি ডেলিভারি</label>
              </div>
            </div>
            <div class="row g-2">
              <div class="col-md-5">
                <input type="text" name="combos[1][name]" class="form-control form-control-sm" value="২ পিস মেগা সেভার কম্বো" placeholder="প্যাকেজের নাম">
              </div>
              <div class="col-md-3">
                <input type="number" name="combos[1][sale_price]" class="form-control form-control-sm" value="3500" placeholder="বিক্রয় মূল্য">
              </div>
              <div class="col-md-4">
                <input type="text" name="combos[1][badge]" class="form-control form-control-sm" value="সবচেয়ে জনপ্রিয় 🔥" placeholder="ব্যাজ">
              </div>
              <input type="hidden" name="combos[1][quantity]" value="2">
              <input type="hidden" name="combos[1][original_price]" value="5000">
            </div>
          </div>

          <!-- Combo 3 -->
          <div class="p-3 bg-light rounded-3 border">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="fw-bold text-dark"><i class="fas fa-gift text-success me-1"></i> প্যাকেজ ৩ (৩ পিস আল্টিমেট কম্বো)</div>
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="combos[2][is_free_delivery]" value="1" checked>
                <label class="form-check-label small">ফ্রি ডেলিভারি</label>
              </div>
            </div>
            <div class="row g-2">
              <div class="col-md-4">
                <input type="text" name="combos[2][name]" class="form-control form-control-sm" value="৩ পিস আল্টিমেট কম্বো" placeholder="প্যাকেজের নাম">
              </div>
              <div class="col-md-3">
                <input type="number" name="combos[2][sale_price]" class="form-control form-control-sm" value="4950" placeholder="বিক্রয় মূল্য">
              </div>
              <div class="col-md-5">
                <input type="text" name="combos[2][gift_text]" class="form-control form-control-sm" value="+ ১টি লেদার বেল্ট একদম ফ্রি" placeholder="উপহার বিবরণ">
              </div>
              <input type="hidden" name="combos[2][quantity]" value="3">
              <input type="hidden" name="combos[2][original_price]" value="7500">
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Color Swatches & Submission -->
      <div class="col-lg-5">
        <div class="card-panel mb-4">
          <div class="panel-header d-flex justify-content-between align-items-center">
            <div class="panel-title"><i class="fas fa-palette me-2"></i>৩. কালার ভ্যারিয়েন্ট ও ছবি</div>
            <button type="button" class="btn btn-xs btn-outline-primary" onclick="addColorRow()"><i class="fas fa-plus me-1"></i>আরও যোগ করুন</button>
          </div>
          <div id="colorRowsContainer">
            <div class="p-3 bg-light rounded-3 border mb-2 color-row">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold">কালার ১ (ডিফল্ট)</span>
              </div>
              <div class="row g-2">
                <div class="col-md-5">
                  <input type="text" name="colors[]" class="form-control form-control-sm" value="ডিপ ইন্ডিগো ব্লু" placeholder="কালারের নাম">
                </div>
                <div class="col-md-7">
                  <input type="text" name="image_urls[]" class="form-control form-control-sm" value="https://images.unsplash.com/photo-1542272604-780c96856592?w=800&auto=format&fit=crop&q=80" placeholder="ইমেজ লিঙ্ক (URL)">
                </div>
              </div>
            </div>

            <div class="p-3 bg-light rounded-3 border mb-2 color-row">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold">কালার ২</span>
                <button type="button" class="btn-close btn-sm" onclick="this.closest('.color-row').remove()"></button>
              </div>
              <div class="row g-2">
                <div class="col-md-5">
                  <input type="text" name="colors[]" class="form-control form-control-sm" value="জেট ব্ল্যাক" placeholder="কালারের নাম">
                </div>
                <div class="col-md-7">
                  <input type="text" name="image_urls[]" class="form-control form-control-sm" value="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&auto=format&fit=crop&q=80" placeholder="ইমেজ লিঙ্ক (URL)">
                </div>
              </div>
            </div>

            <div class="p-3 bg-light rounded-3 border mb-2 color-row">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold">কালার ৩</span>
                <button type="button" class="btn-close btn-sm" onclick="this.closest('.color-row').remove()"></button>
              </div>
              <div class="row g-2">
                <div class="col-md-5">
                  <input type="text" name="colors[]" class="form-control form-control-sm" value="লাইট স্কাই ব্লু" placeholder="কালারের নাম">
                </div>
                <div class="col-md-7">
                  <input type="text" name="image_urls[]" class="form-control form-control-sm" value="https://images.unsplash.com/photo-1604176354204-9268737828e4?w=800&auto=format&fit=crop&q=80" placeholder="ইমেজ লিঙ্ক (URL)">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Submit Box -->
        <div class="card-panel">
          <div class="panel-header">
            <div class="panel-title"><i class="fas fa-rocket me-2"></i>পাবলিশ ও সক্রিয়করণ</div>
          </div>
          <div class="p-2">
            <p class="text-muted small">
              "পাবলিশ করুন" বাটনে ক্লিক করলে আপনার দেওয়া তথ্য ও প্যাকেজগুলো ডাটাবেসে সেভ হবে এবং সাথে সাথে একটি লাইভ ল্যান্ডিং পেজ তৈরি হয়ে যাবে।
            </p>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
              <i class="fas fa-check-circle me-1"></i> ল্যান্ডিং পেজ পাবলিশ করুন
            </button>
          </div>
        </div>

      </div>

    </div>
  </form>

</div>

<script>
  function addColorRow() {
    const container = document.getElementById('colorRowsContainer');
    const idx = container.querySelectorAll('.color-row').length + 1;
    const div = document.createElement('div');
    div.className = 'p-3 bg-light rounded-3 border mb-2 color-row';
    div.innerHTML = `
      <div class="d-flex justify-content-between align-items-center mb-1">
        <span class="small fw-bold">কালার ${idx}</span>
        <button type="button" class="btn-close btn-sm" onclick="this.closest('.color-row').remove()"></button>
      </div>
      <div class="row g-2">
        <div class="col-md-5">
          <input type="text" name="colors[]" class="form-control form-control-sm" placeholder="কালারের নাম">
        </div>
        <div class="col-md-7">
          <input type="text" name="image_urls[]" class="form-control form-control-sm" placeholder="ইমেজ লিঙ্ক (URL)">
        </div>
      </div>
    `;
    container.appendChild(div);
  }
</script>
@endsection
