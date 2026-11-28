@extends('admin.layouts.body')

@section('page_title', 'ব্যানার স্লাইডার সেটিংস')

@section('content')
<div class="page-content" id="page-banners">

  <!-- Header Section -->
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold text-dark mb-1"><i class="fas fa-images text-primary me-2"></i>ব্যানার স্লাইডার ম্যানেজমেন্ট (Banner Slider)</h4>
      <p class="text-muted small mb-0">ওয়েবসাইটের হোমপেজ ক্যারোজেল / ব্যানার স্লাইডার কনফিগারেশন</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-external-link-alt me-1"></i>ওয়েবসাইটে লাইভ দেখুন
      </a>
      <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-plus me-1"></i>নতুন ব্যানার যোগ করুন
      </a>
    </div>
  </div>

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
          <i class="fas fa-sliders-h text-primary me-2"></i>ব্যানার তালিকা
        </div>
        <span class="badge bg-primary rounded-pill font-monospace">{{ $totalBanners ?? $banners->total() }} টি</span>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace">সক্রিয়: {{ $activeBanners ?? 0 }} টি</span>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Search & Filter Form -->
        <form action="{{ route('admin.banners.index') }}" method="GET" class="d-flex align-items-center gap-2">
          <div class="input-group input-group-sm" style="width: 260px;">
            <input 
              type="text" 
              name="search" 
              class="form-control" 
              placeholder="শিরোনাম বা ব্যাজ দিয়ে খুঁজুন..." 
              value="{{ request('search') }}"
            >
            <button class="btn btn-outline-secondary" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>

          @if(request('search'))
            <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-danger btn-sm" title="ফিল্টার মুছুন">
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
            <th scope="col" style="width: 60px;">#ক্রম</th>
            <th scope="col" style="width: 100px;">ছবি</th>
            <th scope="col">শিরোনাম ও হাইলাইট</th>
            <th scope="col">ব্যাজ ও অফার প্রাইস</th>
            <th scope="col">বাটন ও লিংক</th>
            <th scope="col" style="width: 100px;">থিম কালার</th>
            <th scope="col" style="width: 100px;">স্ট্যাটাস</th>
            <th scope="col" class="text-end" style="width: 130px;">অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @forelse($banners as $banner)
            <tr>
              <td class="fw-bold font-monospace text-center">
                <span class="badge bg-light text-dark border">{{ $banner->sort_order }}</span>
              </td>
              <td>
                <div class="position-relative" style="width: 75px; height: 50px;">
                  <img 
                    src="{{ $banner->image_url }}" 
                    alt="{{ $banner->title }}" 
                    class="rounded border shadow-xs object-fit-cover w-100 h-100"
                    onerror="this.src='https://via.placeholder.com/150x100?text=No+Image'"
                  >
                </div>
              </td>
              <td>
                <div class="fw-bold text-dark">{{ $banner->title }}</div>
                @if($banner->title_highlight)
                  <div class="small text-primary fw-semibold">{{ $banner->title_highlight }}</div>
                @endif
                @if($banner->subtitle)
                  <div class="text-muted small text-truncate" style="max-width: 260px;" title="{{ $banner->subtitle }}">
                    {{ $banner->subtitle }}
                  </div>
                @endif
              </td>
              <td>
                @if($banner->badge)
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">
                    {{ $banner->badge }}
                  </span><br>
                @endif
                @if($banner->offer_price)
                  <span class="fw-bold text-dark font-monospace">{{ $banner->offer_price }}</span>
                @endif
                @if($banner->regular_price)
                  <span class="text-muted text-decoration-line-through small font-monospace">{{ $banner->regular_price }}</span>
                @endif
                @if($banner->discount_tag)
                  <span class="badge bg-success small">{{ $banner->discount_tag }}</span>
                @endif
              </td>
              <td>
                @if($banner->btn_text)
                  <span class="badge bg-secondary mb-1">{{ $banner->btn_text }}</span><br>
                @endif
                @if($banner->btn_url)
                  <a href="{{ $banner->btn_url }}" target="_blank" class="small text-muted text-decoration-none font-monospace text-truncate d-inline-block" style="max-width: 150px;">
                    <i class="fas fa-link me-1"></i>{{ $banner->btn_url }}
                  </a>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td>
                <span class="badge bg-dark-subtle text-dark border font-monospace px-2 py-1">
                  {{ $banner->bg_color ?? 'slide-bg-dark' }}
                </span>
              </td>
              <td>
                <form action="{{ route('admin.banners.toggle-status', $banner->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-sm p-0 border-0" title="স্ট্যাটাস পরিবর্তন করুন">
                    @if($banner->status)
                      <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>সক্রিয়</span>
                    @else
                      <span class="badge bg-secondary"><i class="fas fa-times-circle me-1"></i>নিষ্ক্রিয়</span>
                    @endif
                  </button>
                </form>
              </td>
              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-outline-primary" title="সম্পাদনা">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button type="button" class="btn btn-outline-danger" title="মুছে ফেলুন" data-bs-toggle="modal" data-bs-target="#deleteBannerModal{{ $banner->id }}">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </div>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteBannerModal{{ $banner->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $banner->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                      <div class="modal-header">
                        <h5 class="modal-title text-danger fs-6" id="deleteModalLabel{{ $banner->id }}">
                          <i class="fas fa-exclamation-triangle me-2"></i>ব্যানার মুছে ফেলার নিশ্চিতকরণ
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <p class="mb-2">আপনি কি নিশ্চিত যে ব্যানার <strong>"{{ $banner->title }}"</strong> মুছে ফেলতে চান?</p>
                        <div class="alert alert-warning small mb-0">
                          <i class="fas fa-info-circle me-1"></i> এটি মুছে ফেললে ওয়েবসাইটের স্লাইডার থেকে স্থায়ীভাবে মুছে যাবে।
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="d-inline">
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
              <td colspan="8" class="text-center py-5 text-muted">
                <i class="fas fa-images fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-1 fw-bold">কোনো ব্যানার পাওয়া যায়নি!</p>
                <p class="small text-muted">হোমপেজে স্লাইড প্রদর্শন করতে "নতুন ব্যানার যোগ করুন" বাটনে ক্লিক করুন।</p>
                <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm mt-2">
                  <i class="fas fa-plus me-1"></i>নতুন ব্যানার যোগ করুন
                </a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($banners->hasPages())
      <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top pt-3">
        <div class="small text-muted">
          প্রদর্শিত হচ্ছে <strong>{{ $banners->firstItem() }}</strong> থেকে <strong>{{ $banners->lastItem() }}</strong> (মোট <strong>{{ $banners->total() }}</strong> টির মধ্যে)
        </div>
        <div>
          {{ $banners->links() }}
        </div>
      </div>
    @endif

  </div>

</div>
@endsection
