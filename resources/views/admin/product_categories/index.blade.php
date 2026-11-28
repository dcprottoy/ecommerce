@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট ক্যাটাগরি (Product Category)')

@section('content')
<div class="page-content" id="page-product-categories">
  
  <!-- Success / Error Alert Messages -->
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
      <i class="fas fa-check-circle fs-5"></i>
      <div>{{ session('success') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
      <i class="fas fa-exclamation-circle fs-5"></i>
      <div>{{ session('error') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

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

  <!-- Main Card Panel -->
  <div class="card-panel">
    
    <!-- Panel Header -->
    <div class="panel-header d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <div class="panel-title mb-0">
          <i class="fas fa-sitemap text-primary me-2"></i>প্রোডাক্ট ক্যাটাগরি তালিকা (Product Category)
        </div>
        <span class="badge bg-primary rounded-pill font-monospace">{{ $totalCategories }} টি</span>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('admin.product-categories.index') }}" class="d-flex gap-2 flex-wrap">
          <!-- Type Filter -->
          <select name="product_type_id" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
            <option value="">সকল প্রোডাক্ট টাইপ</option>
            @foreach($productTypes as $type)
              <option value="{{ $type->id }}" {{ request('product_type_id') == $type->id ? 'selected' : '' }}>
                {{ $type->name_eng }} ({{ $type->name_bang }})
              </option>
            @endforeach
          </select>

          <!-- Search Input -->
          <div class="input-group input-group-sm" style="width: 210px;">
            <input 
              type="text" 
              name="search" 
              class="form-control" 
              placeholder="ক্যাটাগরি খুঁজুন..." 
              value="{{ request('search') }}"
            >
            <button class="btn btn-outline-secondary" type="submit" title="সার্চ করুন">
              <i class="fas fa-search"></i>
            </button>
            @if(request('search') || request('product_type_id'))
              <a href="{{ route('admin.product-categories.index') }}" class="btn btn-outline-danger" title="ফিল্টার রিসেট">
                <i class="fas fa-times"></i>
              </a>
            @endif
          </div>
        </form>

        <!-- Add Button (Trigger Modal) -->
        <button class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
          <i class="fas fa-plus"></i>
          <span>নতুন ক্যাটাগরি যোগ করুন</span>
        </button>
      </div>
    </div>

    <!-- Table Container -->
    <div class="table-responsive">
      <table class="admin-table table align-middle mb-0">
        <thead>
          <tr>
            <th style="width: 60px;">#ID</th>
            <th>প্রোডাক্ট টাইপ (Product Type)</th>
            <th>ইংরেজি নাম (name_eng)</th>
            <th>বাংলা নাম (name_bang)</th>
            <th>তৈরি করেছেন (created_by)</th>
            <th>আপডেট করেছেন (updated_by)</th>
            <th>তারিখ ও সময় (date)</th>
            <th class="text-end" style="width: 130px;">অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @forelse($productCategories as $item)
            <tr>
              <td>
                <span class="font-monospace text-muted fw-bold">#{{ $item->id }}</span>
              </td>
              <td>
                @if($item->productType)
                  <span class="badge bg-primary-subtle text-primary border px-2 py-1 font-monospace">
                    <i class="fas fa-shapes me-1"></i>{{ $item->productType->name_eng }}
                  </span>
                  <div class="small text-muted font-bn" style="font-size: 0.75rem;">
                    {{ $item->productType->name_bang }}
                  </div>
                @else
                  <span class="badge bg-danger-subtle text-danger">টাইপ ডিলিটেড</span>
                @endif
              </td>
              <td>
                <strong class="text-dark font-monospace fs-6">{{ $item->name_eng }}</strong>
              </td>
              <td>
                <span class="fw-semibold text-dark">{{ $item->name_bang }}</span>
              </td>
              <td>
                @if($item->creator)
                  <span class="badge bg-secondary-subtle text-dark border px-2 py-1 font-bn">
                    <i class="fas fa-user-circle me-1 text-primary"></i>{{ $item->creator->name }}
                  </span>
                @else
                  <span class="text-muted small">আইডি: #{{ $item->created_by ?? 'N/A' }}</span>
                @endif
              </td>
              <td>
                @if($item->updater)
                  <span class="badge bg-light text-muted border px-2 py-1 font-bn">
                    <i class="fas fa-user-pen me-1 text-success"></i>{{ $item->updater->name }}
                  </span>
                @else
                  <span class="text-muted small">আইডি: #{{ $item->updated_by ?? 'N/A' }}</span>
                @endif
              </td>
              <td>
                <div class="d-flex flex-column small">
                  <span class="font-monospace text-dark">
                    <i class="far fa-calendar-alt text-primary me-1"></i>
                    {{ $item->date ? $item->date->format('d M Y') : $item->created_at->format('d M Y') }}
                  </span>
                  <span class="font-monospace text-muted" style="font-size: 0.75rem;">
                    <i class="far fa-clock text-muted me-1"></i>
                    {{ $item->date ? $item->date->format('h:i:s A') : $item->created_at->format('h:i:s A') }}
                  </span>
                </div>
              </td>
              <td class="text-end">
                <div class="d-flex justify-content-end gap-1">
                  <!-- Edit Button (Modal) -->
                  <button 
                    type="button" 
                    class="btn btn-xs btn-outline-primary" 
                    data-bs-toggle="modal" 
                    data-bs-target="#editCategoryModal{{ $item->id }}"
                    title="এডিট করুন"
                  >
                    <i class="fas fa-edit"></i>
                  </button>

                  <!-- Delete Form -->
                  <form action="{{ route('admin.product-categories.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ক্যাটাগরি মুছে ফেলতে চান?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-xs btn-outline-danger" title="মুছে ফেলুন">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </form>
                </div>

                <!-- Edit Modal for this item -->
                <div class="modal fade text-start" id="editCategoryModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content admin-modal border-0 shadow-lg">
                      <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title fs-6 fw-bold">
                          <i class="fas fa-edit me-2"></i>প্রোডাক্ট ক্যাটাগরি এডিট (#{{ $item->id }})
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      
                      <form action="{{ route('admin.product-categories.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                          <div class="row g-3">
                            <div class="col-12">
                              <label class="form-label fw-bold small text-dark">প্রোডাক্ট টাইপ (Parent Product Type) <span class="text-danger">*</span></label>
                              <select name="product_type_id" class="form-select" required>
                                <option value="">প্রোডাক্ট টাইপ নির্বাচন করুন...</option>
                                @foreach($productTypes as $type)
                                  <option value="{{ $type->id }}" {{ old('product_type_id', $item->product_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name_eng }} ({{ $type->name_bang }})
                                  </option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-12">
                              <label class="form-label fw-bold small text-dark">ইংরেজি নাম (Name in English) <span class="text-danger">*</span></label>
                              <input 
                                type="text" 
                                name="name_eng" 
                                class="form-control" 
                                value="{{ old('name_eng', $item->name_eng) }}" 
                                placeholder="যেমন: Slim Fit, Regular Fit, Skinny Fit" 
                                required
                              >
                            </div>

                            <div class="col-12">
                              <label class="form-label fw-bold small text-dark">বাংলা নাম (Name in Bangla) <span class="text-danger">*</span></label>
                              <input 
                                type="text" 
                                name="name_bang" 
                                class="form-control" 
                                value="{{ old('name_bang', $item->name_bang) }}" 
                                placeholder="যেমন: স্লিম ফিট, রেগুলার ফিট" 
                                required
                              >
                            </div>

                            <!-- Automatic Metadata Read-Only Card -->
                            <div class="col-12">
                              <div class="p-3 rounded-3 bg-light border small text-muted">
                                <div class="d-flex justify-content-between mb-1">
                                  <span>তৈরি করেছেন (Created By):</span>
                                  <strong class="text-dark">{{ $item->creator->name ?? 'User #' . $item->created_by }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                  <span>সর্বশেষ আপডেটকারী (Updated By):</span>
                                  <strong class="text-primary">{{ Auth::user()->name ?? 'বর্তমান ইউজার' }} (অটো-আপডেট হবে)</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                  <span>বর্তমান তারিখ (date):</span>
                                  <strong class="text-dark font-monospace">{{ $item->date ? $item->date->format('d M Y, h:i A') : 'N/A' }}</strong>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer bg-light px-4 py-2 border-top">
                          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                          <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-save me-1"></i>পরিবর্তন সেভ করুন
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- /Edit Modal -->

              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-5 text-muted">
                <div class="mb-2"><i class="fas fa-sitemap fs-1 opacity-25"></i></div>
                <div class="fw-bold">কোনো প্রোডাক্ট ক্যাটাগরি পাওয়া যায়নি!</div>
                <p class="small text-muted mb-3">নতুন ক্যাটাগরি তৈরি করতে উপরের বাটনে ক্লিক করুন।</p>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                  <i class="fas fa-plus me-1"></i>প্রথম ক্যাটাগরি তৈরি করুন
                </button>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($productCategories->hasPages())
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 mt-3 border-top">
        <div class="small text-muted">
          প্রদর্শন: {{ $productCategories->firstItem() }} থেকে {{ $productCategories->lastItem() }} (মোট {{ $productCategories->total() }} টি)
        </div>
        <div>
          {{ $productCategories->links() }}
        </div>
      </div>
    @endif

  </div>
</div>

<!-- ================= CREATE PRODUCT CATEGORY MODAL ================= -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content admin-modal border-0 shadow-lg">
      <div class="modal-header bg-primary text-white py-3">
        <h5 class="modal-title fs-6 fw-bold">
          <i class="fas fa-plus-circle me-2"></i>নতুন প্রোডাক্ট ক্যাটাগরি যোগ করুন
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('admin.product-categories.store') }}" method="POST">
        @csrf
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-bold small text-dark">প্রোডাক্ট টাইপ (Parent Product Type) <span class="text-danger">*</span></label>
              <select name="product_type_id" class="form-select" required>
                <option value="">প্রোডাক্ট টাইপ নির্বাচন করুন...</option>
                @foreach($productTypes as $type)
                  <option value="{{ $type->id }}" {{ old('product_type_id') == $type->id ? 'selected' : '' }}>
                    {{ $type->name_eng }} ({{ $type->name_bang }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-bold small text-dark">ইংরেজি নাম (Name in English) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_eng" 
                class="form-control" 
                placeholder="যেমন: Slim Fit, Skinny Fit, Regular Fit" 
                value="{{ old('name_eng') }}" 
                required
              >
            </div>

            <div class="col-12">
              <label class="form-label fw-bold small text-dark">বাংলা নাম (Name in Bangla) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_bang" 
                class="form-control" 
                placeholder="যেমন: স্লিম ফিট, স্কিনি ফিট, রেগুলার ফিট" 
                value="{{ old('name_bang') }}" 
                required
              >
            </div>

            <!-- Auto-fill Info Box -->
            <div class="col-12">
              <div class="p-3 rounded-3 bg-light border small text-muted">
                <div class="d-flex align-items-center gap-2 mb-1 text-primary fw-semibold">
                  <i class="fas fa-info-circle"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                </div>
                <div>• <strong>created_by:</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }} (অটো-সেভ)</div>
                <div>• <strong>updated_by:</strong> {{ Auth::user()->name ?? 'লগইনকৃত ইউজার' }} (অটো-সেভ)</div>
                <div>• <strong>date(with timestamp):</strong> বর্তমান সময় (মডেল ইভেন্ট থেকে অটো-ইনসার্ট হবে)</div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light px-4 py-2 border-top">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">বাতিল</button>
          <button type="submit" class="btn btn-sm btn-primary">
            <i class="fas fa-check-circle me-1"></i>ক্যাটাগরি সেভ করুন
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
