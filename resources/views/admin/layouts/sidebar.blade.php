<!-- ══════════════════════════════════════════
     SIDEBAR
══════════════════════════════════════════ -->

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon"><i class="fas fa-vest-patches"></i></div>
      <div>
        <div class="brand-name">DenimCraft BD</div>
        <div class="brand-sub">Admin Panel</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">মেইন মেনু</div>

      <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-th-large"></i><span>ড্যাশবোর্ড</span>
      </a>
      <a href="{{ route('admin.orders') }}" class="nav-item {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
        <i class="fas fa-shopping-bag"></i><span>অর্ডার ম্যানেজমেন্ট</span>
        <span class="nav-badge">12</span>
      </a>
      <a href="{{ route('admin.products') }}" class="nav-item {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
        <i class="fas fa-box-open"></i><span>প্রোডাক্ট ম্যানেজমেন্ট</span>
      </a>
      <a href="{{ route('admin.inventory') }}" class="nav-item {{ request()->routeIs('admin.inventory*') ? 'active' : '' }}">
        <i class="fas fa-warehouse"></i><span>ইনভেন্টরি / স্টক</span>
      </a>
      <a href="{{ route('admin.customers') }}" class="nav-item {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
        <i class="fas fa-users"></i><span>কাস্টমার লিস্ট</span>
      </a>

      <div class="nav-section-label">মার্কেটিং</div>
      <a href="{{ route('admin.offers') }}" class="nav-item {{ request()->routeIs('admin.offers*') ? 'active' : '' }}">
        <i class="fas fa-tags"></i><span>অফার ও কুপন</span>
      </a>
      <a href="{{ route('admin.pixel') }}" class="nav-item {{ request()->routeIs('admin.pixel*') ? 'active' : '' }}">
        <i class="fab fa-facebook"></i><span>Facebook Pixel</span>
      </a>
      <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
        <i class="fas fa-chart-line"></i><span>রিপোর্ট ও অ্যানালিটিক্স</span>
      </a>

      <div class="nav-section-label">ল্যান্ডিং পেজ</div>
      <a href="{{ route('admin.landingpage.index') }}" class="nav-item {{ request()->routeIs('admin.landingpage.index') ? 'active' : '' }}">
        <i class="fas fa-layer-group"></i><span>সকল ল্যান্ডিং পেজ</span>
      </a>
      <a href="{{ route('admin.landingpage.create') }}" class="nav-item {{ request()->routeIs('admin.landingpage.create') ? 'active' : '' }}">
        <i class="fas fa-file-circle-plus"></i><span>নতুন ল্যান্ডিং পেজ</span>
      </a>
      <a href="{{ route('landingpage.jeans') }}" class="nav-item" target="_blank">
        <i class="fas fa-external-link-alt"></i><span>লাইভ ভিউ</span>
      </a>

      <div class="nav-section-label">সেটিংস</div>
      <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
        <i class="fas fa-cog"></i><span>সাইট সেটিংস</span>
      </a>
      <div class="nav-section-label">প্রতিষ্ঠান সেটিংস</div>
      <a href="{{ route('admin.orgsetup') }}" class="nav-item {{ request()->routeIs('admin.orgsetup*') ? 'active' : '' }}">
        <i class="fas fa-building"></i><span>প্রতিষ্ঠান সেটাপ</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="d-flex align-items-center gap-2">
        <div class="admin-avatar">A</div>
        <div>
          <div class="admin-name">Admin User</div>
          <div class="admin-role">Super Admin</div>
        </div>
      </div>
      <button class="btn-logout" title="লগআউট"><i class="fas fa-sign-out-alt"></i></button>
    </div>
  </aside>
