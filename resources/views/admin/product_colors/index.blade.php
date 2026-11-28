@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট কালার সেটিংস')

@section('content')
<div class="page-content" id="page-product-colors">

  <!-- Header Section -->
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-palette text-primary me-2"></i>প্রোডাক্ট কালার তালিকা (Product Color)</h4>
      <p class="text-muted small mb-0">সেটিংস &rarr; কালার ম্যানেজমেন্ট ও কোড তালিকা</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.product-colors.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-plus me-1"></i>নতুন কালার যোগ করুন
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
          <i class="fas fa-palette text-primary me-2"></i>প্রোডাক্ট কালার তালিকা
        </div>
        <span class="badge bg-primary rounded-pill font-monospace">{{ $totalColors ?? $colors->total() }} টি</span>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Search & Filter Form -->
        <form action="{{ route('admin.product-colors.index') }}" method="GET" class="d-flex align-items-center gap-2">
          <div class="input-group input-group-sm" style="width: 250px;">
            <input 
              type="text" 
              name="search" 
              class="form-control" 
              placeholder="কালারের নাম বা কোড দিয়ে খুঁজুন..." 
              value="{{ request('search') }}"
            >
            <button class="btn btn-outline-secondary" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>

          @if(request('search'))
            <a href="{{ route('admin.product-colors.index') }}" class="btn btn-outline-danger btn-sm" title="ফিল্টার মুছুন">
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
            <th scope="col" style="width: 100px;">কালার প্রিভিউ</th>
            <th scope="col">ইংরেজি নাম (Name Eng)</th>
            <th scope="col">বাংলা নাম (Name Bang)</th>
            <th scope="col">কালার কোড (HEX)</th>
            <th scope="col">তৈরি করেছেন (Created By)</th>
            <th scope="col">আপডেট করেছেন (Updated By)</th>
            <th scope="col">তারিখ (Date/Time)</th>
            <th scope="col" class="text-end" style="width: 120px;">অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @forelse($colors as $color)
            <tr>
              <td class="fw-bold font-monospace text-muted">#{{ $color->id }}</td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="d-inline-block rounded shadow-sm border" style="background-color: {{ $color->color_code ?? '#cccccc' }}; width: 26px; height: 26px;"></span>
                </div>
              </td>
              <td>
                <span class="fw-bold text-dark">{{ $color->name_eng }}</span>
              </td>
              <td class="text-secondary fw-semibold">{{ $color->name_bang }}</td>
              <td>
                <span class="badge bg-light text-dark border font-monospace px-2 py-1">
                  {{ $color->color_code ?? 'N/A' }}
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center gap-1 small">
                  <i class="fas fa-user-circle text-muted"></i>
                  <span>{{ $color->creator->name ?? 'System' }}</span>
                </div>
              </td>
              <td>
                @if($color->updater)
                  <div class="d-flex align-items-center gap-1 small">
                    <i class="fas fa-user-edit text-muted"></i>
                    <span>{{ $color->updater->name }}</span>
                  </div>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td>
                <span class="small text-muted font-monospace" title="{{ $color->date }}">
                  <i class="far fa-clock me-1"></i>{{ $color->date ? \Carbon\Carbon::parse($color->date)->format('d M, Y h:i A') : 'N/A' }}
                </span>
              </td>
              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-primary" title="এডিট করুন" data-bs-toggle="modal" data-bs-target="#editModal{{ $color->id }}">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button type="button" class="btn btn-outline-danger" title="মুছে ফেলুন" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $color->id }}">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </div>

                <!-- Edit Color Modal -->
                <div class="modal fade" id="editModal{{ $color->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $color->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                      <div class="modal-header border-bottom">
                        <h5 class="modal-title fs-6 fw-bold text-dark" id="editModalLabel{{ $color->id }}">
                          <i class="fas fa-edit text-primary me-2"></i>কালার সম্পাদনা (#{{ $color->id }})
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>

                      <form action="{{ route('admin.product-colors.update', $color->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">
                          <div class="mb-3">
                            <label class="form-label fw-bold small text-dark">
                              কালারের নাম (English) <span class="text-danger">*</span>
                            </label>
                            <input 
                              type="text" 
                              name="name_eng" 
                              class="form-control" 
                              value="{{ old('name_eng', $color->name_eng) }}" 
                              required 
                              placeholder="e.g. Navy Blue"
                            >
                          </div>

                          <div class="mb-3">
                            <label class="form-label fw-bold small text-dark">
                              কালারের নাম (বাংলা) <span class="text-danger">*</span>
                            </label>
                            <input 
                              type="text" 
                              name="name_bang" 
                              class="form-control" 
                              value="{{ old('name_bang', $color->name_bang) }}" 
                              required 
                              placeholder="যেমন: নেভি ব্লু"
                            >
                          </div>

                          <div class="mb-3">
                            <label class="form-label fw-bold small text-dark">
                              কালার কোড (HEX Code)
                            </label>
                            <div class="input-group">
                              <input 
                                type="color" 
                                id="modal_picker_{{ $color->id }}" 
                                class="form-control form-control-color" 
                                value="{{ old('color_code', $color->color_code ?? '#000000') }}" 
                                title="পছন্দের কালার বাছাই করুন"
                                oninput="document.getElementById('modal_code_{{ $color->id }}').value = this.value"
                              >
                              <input 
                                type="text" 
                                name="color_code" 
                                id="modal_code_{{ $color->id }}" 
                                class="form-control font-monospace" 
                                value="{{ old('color_code', $color->color_code) }}"
                                placeholder="#000000"
                                oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)) document.getElementById('modal_picker_{{ $color->id }}').value = this.value"
                              >
                            </div>
                            <span class="text-muted small">রং বাছাই করতে পিকারে ক্লিক করুন অথবা হেক্স কোড লিখুন।</span>
                          </div>

                          <div class="p-3 rounded-3 bg-light border small text-muted">
                            <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                              <i class="fas fa-shield-alt"></i> স্বয়ংক্রিয় মডেল ট্র্যাকিং তথ্য:
                            </div>
                            <div>• <strong>মূল নির্মাতা (created_by):</strong> {{ $color->creator->name ?? 'System' }}</div>
                            <div>• <strong>আপডেটকারী (updated_by):</strong> {{ Auth::user()->name ?? 'বর্তমান লগইনকৃত ইউজার' }}</div>
                            <div>• <strong>তৈরির তারিখ (date):</strong> {{ $color->date ? \Carbon\Carbon::parse($color->date)->format('d M, Y h:i:s A') : 'N/A' }}</div>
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
                <div class="modal fade" id="deleteModal{{ $color->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $color->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                      <div class="modal-header">
                        <h5 class="modal-title text-danger fs-6" id="deleteModalLabel{{ $color->id }}">
                          <i class="fas fa-exclamation-triangle me-2"></i>মুছে ফেলার নিশ্চিতকরণ
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <p class="mb-2">আপনি কি নিশ্চিত যে আপনি কালার <strong>"{{ $color->name_eng }} ({{ $color->name_bang }})"</strong> মুছে ফেলতে চান?</p>
                        <div class="alert alert-warning small mb-0">
                          <i class="fas fa-info-circle me-1"></i> এই রেকর্ডটি মুছে ফেললে ডাটাবেজ থেকে স্থায়ীভাবে মুছে যাবে।
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <form action="{{ route('admin.product-colors.destroy', $color->id) }}" method="POST" class="d-inline">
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
                <i class="fas fa-palette fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-1 fw-bold">কোনো কালার পাওয়া যায়নি!</p>
                <p class="small text-muted">নতুন কালার যোগ করতে "নতুন কালার যোগ করুন" বাটনে ক্লিক করুন।</p>
                <a href="{{ route('admin.product-colors.create') }}" class="btn btn-primary btn-sm mt-2">
                  <i class="fas fa-plus me-1"></i>নতুন কালার যোগ করুন
                </a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($colors->hasPages())
      <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top pt-3">
        <div class="small text-muted">
          প্রদর্শিত হচ্ছে <strong>{{ $colors->firstItem() }}</strong> থেকে <strong>{{ $colors->lastItem() }}</strong> (মোট <strong>{{ $colors->total() }}</strong> টির মধ্যে)
        </div>
        <div>
          {{ $colors->links() }}
        </div>
      </div>
    @endif

  </div>

</div>
@endsection
