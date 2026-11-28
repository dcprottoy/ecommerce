@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট সাইজ সেটিংস')

@section('content')
<div class="page-content" id="page-sizes">

  <!-- Header Section -->
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-ruler-combined text-primary me-2"></i>সাইজ তালিকা (Size Management)</h4>
      <p class="text-muted small mb-0">সেটিংস &rarr; সাইজ লেবেল ও ক্যাটাগরি তালিকা</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.sizes.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-plus me-1"></i>নতুন সাইজ যোগ করুন
      </a>
    </div>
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

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
      <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
      <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Main Card Panel -->
  <div class="card-panel">
    
    <!-- Table Header & Filters -->
    <div class="panel-header border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <div class="panel-title mb-0">
          <i class="fas fa-ruler-combined text-primary me-2"></i>সাইজ তালিকা
        </div>
        <span class="badge bg-primary rounded-pill font-monospace">{{ $totalSizes ?? $sizes->total() }} টি</span>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Search & Filter Form -->
        <form action="{{ route('admin.sizes.index') }}" method="GET" class="d-flex align-items-center gap-2">
          <div class="input-group input-group-sm" style="width: 250px;">
            <input 
              type="text" 
              name="search" 
              class="form-control" 
              placeholder="লেবেল বা নাম দিয়ে খুঁজুন..." 
              value="{{ request('search') }}"
            >
            <button class="btn btn-outline-secondary" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>

          @if(request('search'))
            <a href="{{ route('admin.sizes.index') }}" class="btn btn-outline-danger btn-sm" title="ফিল্টার মুছুন">
              <i class="fas fa-times"></i>
            </a>
          @endif
        </form>
      </div>
    </div>

    <!-- Table Responsive -->
    <div class="table-responsive">
      <table class="table table-hover align-middle admin-table mb-0">
        <thead class="table-light">
          <tr>
            <th scope="col" style="width: 70px;">#ID</th>
            <th scope="col" style="width: 110px;">লেবেল (Label)</th>
            <th scope="col">ইংরেজি নাম (Name Eng)</th>
            <th scope="col">বাংলা নাম (Name Bang)</th>
            <th scope="col">আপার গ্রুপ (Upper)</th>
            <th scope="col">তৈরি করেছেন (Created By)</th>
            <th scope="col">আপডেট করেছেন (Updated By)</th>
            <th scope="col">তারিখ (Date/Time)</th>
            <th scope="col" class="text-end" style="width: 120px;">অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sizes as $size)
            <tr>
              <td class="fw-bold font-monospace text-muted">#{{ $size->id }}</td>
              <td>
                <span class="badge bg-indigo-subtle text-indigo border border-indigo-subtle px-2 py-1 fs-6 fw-bold">
                  {{ $size->label ?? 'N/A' }}
                </span>
              </td>
              <td>
                <span class="fw-bold text-dark">{{ $size->name_eng }}</span>
              </td>
              <td class="text-secondary fw-semibold">{{ $size->name_bang }}</td>
              <td>
                @if($size->upper)
                  <span class="badge bg-light text-secondary border px-2 py-1">
                    {{ $size->upper }}
                  </span>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center gap-1 small">
                  <i class="fas fa-user-circle text-muted"></i>
                  <span>{{ $size->creator->name ?? 'System' }}</span>
                </div>
              </td>
              <td>
                @if($size->updater)
                  <div class="d-flex align-items-center gap-1 small">
                    <i class="fas fa-user-edit text-muted"></i>
                    <span>{{ $size->updater->name }}</span>
                  </div>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td>
                <span class="small text-muted font-monospace" title="{{ $size->date }}">
                  <i class="far fa-clock me-1"></i>{{ $size->date ? \Carbon\Carbon::parse($size->date)->format('d M, Y h:i A') : 'N/A' }}
                </span>
              </td>
              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-primary" title="এডিট করুন" data-bs-toggle="modal" data-bs-target="#editModal{{ $size->id }}">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button type="button" class="btn btn-outline-danger" title="মুছে ফেলুন" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $size->id }}">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </div>

                <!-- Edit Size Modal -->
                <div class="modal fade" id="editModal{{ $size->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $size->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                      <div class="modal-header border-bottom">
                        <h5 class="modal-title fs-6 fw-bold text-dark" id="editModalLabel{{ $size->id }}">
                          <i class="fas fa-edit text-primary me-2"></i>সাইজ সম্পাদনা (#{{ $size->id }})
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>

                      <form action="{{ route('admin.sizes.update', $size->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">
                          <div class="row g-3">
                            <div class="col-md-6">
                              <label class="form-label fw-bold small text-dark">
                                লেবেল / সাইজ কোড (Label) <span class="text-danger">*</span>
                              </label>
                              <input 
                                type="text" 
                                name="label" 
                                class="form-control font-monospace" 
                                value="{{ old('label', $size->label) }}" 
                                required 
                                placeholder="যেমন: S, M, L, XL, 32"
                              >
                            </div>

                            <div class="col-md-6">
                              <label class="form-label fw-bold small text-dark">
                                আপার গ্রুপ (Upper)
                              </label>
                              <input 
                                type="text" 
                                name="upper" 
                                class="form-control" 
                                value="{{ old('upper', $size->upper) }}" 
                                placeholder="যেমন: TOP, BOTTOM, FOOTWEAR"
                              >
                            </div>

                            <div class="col-md-6">
                              <label class="form-label fw-bold small text-dark">
                                ইংরেজি নাম (English) <span class="text-danger">*</span>
                              </label>
                              <input 
                                type="text" 
                                name="name_eng" 
                                class="form-control" 
                                value="{{ old('name_eng', $size->name_eng) }}" 
                                required 
                                placeholder="যেমন: Extra Large"
                              >
                            </div>

                            <div class="col-md-6">
                              <label class="form-label fw-bold small text-dark">
                                বাংলা নাম (বাংলা) <span class="text-danger">*</span>
                              </label>
                              <input 
                                type="text" 
                                name="name_bang" 
                                class="form-control" 
                                value="{{ old('name_bang', $size->name_bang) }}" 
                                required 
                                placeholder="যেমন: এক্সট্রা লার্জ"
                              >
                            </div>

                            <div class="col-12">
                              <div class="p-3 rounded-3 bg-light border small text-muted">
                                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                                  <i class="fas fa-shield-alt"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                                </div>
                                <div>• <strong>মূল নির্মাতা (created_by):</strong> {{ $size->creator->name ?? 'System' }}</div>
                                <div>• <strong>আপডেটকারী (updated_by):</strong> {{ Auth::user()->name ?? 'বর্তমান লগইনকৃত ইউজার' }}</div>
                                <div>• <strong>তৈরির তারিখ (date):</strong> {{ $size->date ? \Carbon\Carbon::parse($size->date)->format('d M, Y h:i:s A') : 'N/A' }}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="modal-footer border-top">
                          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                          <button type="submit" class="btn btn-sm btn-primary px-3">
                            <i class="fas fa-save me-1"></i>আপডেট করুন
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal{{ $size->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $size->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                      <div class="modal-header">
                        <h5 class="modal-title text-danger fs-6" id="deleteModalLabel{{ $size->id }}">
                          <i class="fas fa-exclamation-triangle me-2"></i>মুছে ফেলার নিশ্চিতকরণ
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <p class="mb-2">আপনি কি নিশ্চিত যে আপনি সাইজ <strong>"{{ $size->label }} - {{ $size->name_eng }}"</strong> মুছে ফেলতে চান?</p>
                        <div class="alert alert-warning small mb-0">
                          <i class="fas fa-info-circle me-1"></i> এই রেকর্ডটি মুছে ফেললে ডাটাবেজ থেকে স্থায়ীভাবে মুছে যাবে।
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <form action="{{ route('admin.sizes.destroy', $size->id) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash me-1"></i>মুছে ফেলুন
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center py-5 text-muted">
                <i class="fas fa-ruler-combined fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-1 fw-bold">কোনো সাইজ পাওয়া যায়নি!</p>
                <p class="small text-muted">নতুন সাইজ যোগ করতে "নতুন সাইজ যোগ করুন" বাটনে ক্লিক করুন।</p>
                <a href="{{ route('admin.sizes.create') }}" class="btn btn-primary btn-sm mt-2">
                  <i class="fas fa-plus me-1"></i>নতুন সাইজ যোগ করুন
                </a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($sizes->hasPages())
      <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top pt-3">
        <div class="small text-muted">
          প্রদর্শিত হচ্ছে <strong>{{ $sizes->firstItem() }}</strong> থেকে <strong>{{ $sizes->lastItem() }}</strong> (মোট <strong>{{ $sizes->total() }}</strong> টির মধ্যে)
        </div>
        <div>
          {{ $sizes->links() }}
        </div>
      </div>
    @endif

  </div>

</div>
@endsection
