@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট টাইপ (Product Type)')

@section('content')
<div class="page-content" id="page-product-types">
  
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
          <i class="fas fa-shapes text-primary me-2"></i>প্রোডাক্ট টাইপ তালিকা (Product Type)
        </div>
        <span class="badge bg-primary rounded-pill font-monospace">{{ $totalTypes }} টি</span>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.product-types.index') }}" class="d-flex gap-1">
          <div class="input-group input-group-sm" style="width: 240px;">
            <input 
              type="text" 
              name="search" 
              class="form-control" 
              placeholder="নাম দিয়ে খুঁজুন..." 
              value="{{ request('search') }}"
            >
            <button class="btn btn-outline-secondary" type="submit" title="সার্চ করুন">
              <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
              <a href="{{ route('admin.product-types.index') }}" class="btn btn-outline-danger" title="সার্চ রিসেট">
                <i class="fas fa-times"></i>
              </a>
            @endif
          </div>
        </form>

        <!-- Add Button (Trigger Modal) -->
        <button class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#createTypeModal">
          <i class="fas fa-plus"></i>
          <span>নতুন টাইপ যোগ করুন</span>
        </button>
      </div>
    </div>

    <!-- Table Container -->
    <div class="table-responsive">
      <table class="admin-table table align-middle mb-0">
        <thead>
          <tr>
            <th style="width: 70px;">#ID</th>
            <th>ইংরেজি নাম (name_eng)</th>
            <th>বাংলা নাম (name_bang)</th>
            <th>তৈরি করেছেন (created_by)</th>
            <th>আপডেট করেছেন (updated_by)</th>
            <th>তারিখ ও সময় (date)</th>
            <th class="text-end" style="width: 140px;">অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @forelse($productTypes as $item)
            <tr>
              <td>
                <span class="font-monospace text-muted fw-bold">#{{ $item->id }}</span>
              </td>
              <td>
                <strong class="text-primary font-monospace fs-6">{{ $item->name_eng }}</strong>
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
                    data-bs-target="#editTypeModal{{ $item->id }}"
                    title="এডিট করুন"
                  >
                    <i class="fas fa-edit"></i>
                  </button>

                  <!-- Delete Form -->
                  <form action="{{ route('admin.product-types.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই প্রোডাক্ট টাইপটি মুছে ফেলতে চান?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-xs btn-outline-danger" title="মুছে ফেলুন">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </form>
                </div>

                <!-- Edit Modal for this item -->
                <div class="modal fade text-start" id="editTypeModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content admin-modal border-0 shadow-lg">
                      <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title fs-6 fw-bold">
                          <i class="fas fa-edit me-2"></i>প্রোডাক্ট টাইপ এডিট (#{{ $item->id }})
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      
                      <form action="{{ route('admin.product-types.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                          <div class="row g-3">
                            <div class="col-12">
                              <label class="form-label fw-bold small text-dark">ইংরেজি নাম (Name in English) <span class="text-danger">*</span></label>
                              <input 
                                type="text" 
                                name="name_eng" 
                                class="form-control" 
                                value="{{ old('name_eng', $item->name_eng) }}" 
                                placeholder="যেমন: Slim Fit Denim" 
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
                                placeholder="যেমন: স্লিম ফিট ডেনিম" 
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
              <td colspan="7" class="text-center py-5 text-muted">
                <div class="mb-2"><i class="fas fa-shapes fs-1 opacity-25"></i></div>
                <div class="fw-bold">কোনো প্রোডাক্ট টাইপ পাওয়া যায়নি!</div>
                <p class="small text-muted mb-3">নতুন প্রোডাক্ট টাইপ যোগ করতে উপরের বাটনে ক্লিক করুন।</p>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createTypeModal">
                  <i class="fas fa-plus me-1"></i>প্রথম টাইপ তৈরি করুন
                </button>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($productTypes->hasPages())
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 mt-3 border-top">
        <div class="small text-muted">
          প্রদর্শন: {{ $productTypes->firstItem() }} থেকে {{ $productTypes->lastItem() }} (মোট {{ $productTypes->total() }} টি)
        </div>
        <div>
          {{ $productTypes->links() }}
        </div>
      </div>
    @endif

  </div>
</div>

<!-- ================= CREATE PRODUCT TYPE MODAL ================= -->
<div class="modal fade" id="createTypeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content admin-modal border-0 shadow-lg">
      <div class="modal-header bg-primary text-white py-3">
        <h5 class="modal-title fs-6 fw-bold">
          <i class="fas fa-plus-circle me-2"></i>নতুন প্রোডাক্ট টাইপ যোগ করুন
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('admin.product-types.store') }}" method="POST">
        @csrf
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-bold small text-dark">ইংরেজি নাম (Name in English) <span class="text-danger">*</span></label>
              <input 
                type="text" 
                name="name_eng" 
                class="form-control" 
                placeholder="যেমন: Denim Jeans, Smartwatch, Polo Shirt" 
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
                placeholder="যেমন: ডেনিম জিন্স, স্মার্টওয়াচ, পোলো শার্ট" 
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
            <i class="fas fa-check-circle me-1"></i>টাইপ সেভ করুন
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
