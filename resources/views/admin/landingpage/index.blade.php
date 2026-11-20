@extends('admin.layouts.body')

@section('page_title', 'ল্যান্ডিং পেজসমূহ')

@section('content')
<div class="page-content" id="page-landingpages-list">

  <!-- Header Banner -->
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1" style="color: var(--denim-dark2);">
        <i class="fas fa-layer-group text-primary me-2"></i>সকল ল্যান্ডিং পেজ ক্যাম্পেইন
      </h4>
      <p class="text-muted small mb-0">একসাথে একাধিক ল্যান্ডিং পেজ পরিচালনা করুন ও একই সময়ে সবগুলোকে লাইভ রাখুন</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.landingpage.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle me-1"></i>নতুন ল্যান্ডিং পেজ তৈরি করুন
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
      <ul class="mb-0 ps-3 small">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <!-- KPI Quick Stats -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="stat-card stat-primary">
        <div class="stat-icon"><i class="fas fa-globe"></i></div>
        <div class="stat-info">
          <div class="stat-value">{{ $totalLandingPages }}</div>
          <div class="stat-label">মোট তৈরি ল্যান্ডিং পেজ</div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card stat-success">
        <div class="stat-icon"><i class="fas fa-tower-broadcast"></i></div>
        <div class="stat-info">
          <div class="stat-value">{{ $activePages }}</div>
          <div class="stat-label">বর্তমানে লাইভ / প্রকাশিত পেজ</div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card stat-warning">
        <div class="stat-icon"><i class="fas fa-cart-shopping"></i></div>
        <div class="stat-info">
          <div class="stat-value">{{ $totalOrders }}</div>
          <div class="stat-label">ল্যান্ডিং পেজ থেকে মোট অর্ডার</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Landing Pages Table Card -->
  <div class="card-panel">
    <div class="panel-header flex-wrap gap-2">
      <div class="panel-title"><i class="fas fa-list me-2"></i>ল্যান্ডিং পেজ তালিকা</div>
      <div class="d-flex gap-2">
        <input type="text" id="landingSearchInput" class="form-control form-control-sm" placeholder="পেজের নাম দিয়ে খুঁজুন..." style="width:240px" oninput="filterLandingPages(this.value)">
      </div>
    </div>

    <div class="table-responsive">
      <table class="admin-table" id="landingPagesTable">
        <thead>
          <tr>
            <th>ক্যাম্পেইন / প্রোডাক্ট</th>
            <th>লাইভ লিংক (URL)</th>
            <th>মূল্য</th>
            <th>কম্বো অফার</th>
            <th>প্রাপ্ত অর্ডার</th>
            <th>স্ট্যাটাস</th>
            <th>অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @forelse($landingPages as $lp)
            @php
              $firstImg = $lp->images->first();
              $imgSrc = $firstImg ? $firstImg->thumb_url ?? $firstImg->image_url : 'https://images.unsplash.com/photo-1542272604-780c96856592?w=160&auto=format&fit=crop&q=80';
              $liveUrl = url('/landingpage/' . $lp->slug);
            @endphp
            <tr class="lp-row" data-name="{{ strtolower($lp->name) }}">
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ $imgSrc }}" alt="{{ $lp->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">
                  <div>
                    <strong class="text-dark d-block" style="max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                      {{ $lp->name }}
                    </strong>
                    @if($lp->badge)
                      <span class="badge bg-danger-subtle text-danger small" style="font-size:11px;">{{ $lp->badge }}</span>
                    @endif
                  </div>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center gap-1">
                  <a href="{{ $liveUrl }}" target="_blank" class="text-primary text-decoration-none small text-truncate" style="max-width:220px;" title="{{ $liveUrl }}">
                    /landingpage/{{ $lp->slug }}
                  </a>
                  <button type="button" class="btn btn-xs btn-outline-secondary" onclick="copyLandingUrl('{{ $liveUrl }}', this)" title="লিঙ্ক কপি করুন">
                    <i class="fas fa-copy"></i>
                  </button>
                </div>
              </td>
              <td>
                <div><strong class="text-indigo">৳ {{ number_format($lp->sale_price) }}</strong></div>
                <small class="text-muted text-decoration-line-through">৳ {{ number_format($lp->original_price) }}</small>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $lp->combos->count() }}টি প্যাকেজ</span>
              </td>
              <td>
                <strong class="badge bg-success-subtle text-success fs-7">
                  <i class="fas fa-shopping-bag me-1"></i>{{ $lp->orders_count }}টি অর্ডার
                </strong>
              </td>
              <td>
                <form action="{{ route('admin.landingpage.toggle', $lp->id) }}" method="POST" class="d-inline">
                  @csrf
                  @if($lp->is_active)
                    <button type="submit" class="badge-status delivered border-0 bg-transparent cursor-pointer" title="ক্লিক করে নিষ্ক্রিয় করুন">
                      <i class="fas fa-check-circle me-1"></i>লাইভ (Published)
                    </button>
                  @else
                    <button type="submit" class="badge-status pending border-0 bg-transparent cursor-pointer text-muted" title="ক্লিক করে লাইভ করুন">
                      <i class="fas fa-pause-circle me-1"></i>ড্রাফট (Inactive)
                    </button>
                  @endif
                </form>
              </td>
              <td>
                <div class="d-flex gap-1">
                  <!-- Live Preview Link -->
                  <a href="{{ $liveUrl }}" target="_blank" class="btn-action" title="লাইভ পেজ দেখুন">
                    <i class="fas fa-external-link-alt text-primary"></i>
                  </a>

                  <!-- 1-Click Duplicate -->
                  <form action="{{ route('admin.landingpage.duplicate', $lp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('এই ল্যান্ডিং পেজটি ডুপ্লিকেট করবেন?')">
                    @csrf
                    <button type="submit" class="btn-action" title="১-ক্লিকে ডুপ্লিকেট করুন">
                      <i class="fas fa-clone text-info"></i>
                    </button>
                  </form>

                  <!-- Delete -->
                  <form action="{{ route('admin.landingpage.destroy', $lp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ল্যান্ডিং পেজটি মুছে ফেলতে চান?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action" title="মুছে ফেলুন">
                      <i class="fas fa-trash text-danger"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4 text-muted">
                কোনো ল্যান্ডিং পেজ পাওয়া যায়নি। <a href="{{ route('admin.landingpage.create') }}">নতুন তৈরি করুন</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Copy Notification Toast Script -->
<script>
  function copyLandingUrl(url, btn) {
    navigator.clipboard.writeText(url).then(() => {
      const icon = btn.querySelector('i');
      const origClass = icon.className;
      icon.className = 'fas fa-check text-success';
      setTimeout(() => {
        icon.className = origClass;
      }, 1800);
      if (typeof showToast === 'function') {
        showToast('ল্যান্ডিং পেজের লিঙ্ক কপি হয়েছে!');
      } else {
        alert('কপি হয়েছে: ' + url);
      }
    });
  }

  function filterLandingPages(term) {
    const q = term.toLowerCase().trim();
    document.querySelectorAll('.lp-row').forEach(row => {
      const name = row.getAttribute('data-name') || '';
      row.style.display = (!q || name.includes(q)) ? '' : 'none';
    });
  }
</script>
@endsection
