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

    @php
      $isMainActive = request()->routeIs('admin.dashboard*', 'admin.orders*', 'admin.products*', 'admin.inventory*', 'admin.customers*');
      $isMarketingActive = request()->routeIs('admin.offers*', 'admin.pixel*', 'admin.reports*', 'admin.banners*');
      $isLandingActive = request()->routeIs('admin.landingpage*', 'landingpage.*');
      $isSettingsActive = request()->routeIs('admin.settings*', 'admin.product-types*', 'admin.product-categories*', 'admin.product-sub-categories*', 'admin.product-colors*', 'admin.sizes*');
      $isOrgActive = request()->routeIs('admin.orgsetup*');

      if (!$isMainActive && !$isMarketingActive && !$isLandingActive && !$isSettingsActive && !$isOrgActive) {
          $isMainActive = true;
      }
    @endphp

    <nav class="sidebar-nav" id="sidebarAccordion">

      <!-- 1. মেইন মেনু -->
      <div class="nav-accordion-group">
        <button class="nav-accordion-toggle {{ $isMainActive ? 'has-active-child' : '' }}" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menuMainMenu" 
                aria-expanded="{{ $isMainActive ? 'true' : 'false' }}" 
                aria-controls="menuMainMenu">
          <div class="nav-group-title">
            <i class="fas fa-th-large toggle-icon"></i>
            <span>মেইন মেনু</span>
          </div>
          <span class="nav-accordion-count">5</span>
          <i class="fas fa-chevron-down accordion-arrow"></i>
        </button>

        <div class="collapse {{ $isMainActive ? 'show' : '' }}" id="menuMainMenu" data-bs-parent="#sidebarAccordion">
          <div class="nav-sub-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-sub-item {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
              <i class="fas fa-chart-pie"></i><span>ড্যাশবোর্ড</span>
            </a>
            <a href="{{ route('admin.orders') }}" class="nav-sub-item {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
              <i class="fas fa-shopping-bag"></i><span>অর্ডার ম্যানেজমেন্ট</span>
              <span class="nav-badge">12</span>
            </a>
            <a href="{{ route('admin.products') }}" class="nav-sub-item {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
              <i class="fas fa-box-open"></i><span>প্রোডাক্ট ম্যানেজমেন্ট</span>
            </a>
            <a href="{{ route('admin.inventory') }}" class="nav-sub-item {{ request()->routeIs('admin.inventory*') ? 'active' : '' }}">
              <i class="fas fa-warehouse"></i><span>ইনভেন্টরি / স্টক</span>
            </a>
            <a href="{{ route('admin.customers') }}" class="nav-sub-item {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
              <i class="fas fa-users"></i><span>কাস্টমার লিস্ট</span>
            </a>
          </div>
        </div>
      </div>

      <!-- 2. মার্কেটিং -->
      <div class="nav-accordion-group">
        <button class="nav-accordion-toggle {{ $isMarketingActive ? 'has-active-child' : '' }}" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menuMarketing" 
                aria-expanded="{{ $isMarketingActive ? 'true' : 'false' }}" 
                aria-controls="menuMarketing">
          <div class="nav-group-title">
            <i class="fas fa-bullhorn toggle-icon"></i>
            <span>মার্কেটিং</span>
          </div>
          <span class="nav-accordion-count">4</span>
          <i class="fas fa-chevron-down accordion-arrow"></i>
        </button>

        <div class="collapse {{ $isMarketingActive ? 'show' : '' }}" id="menuMarketing" data-bs-parent="#sidebarAccordion">
          <div class="nav-sub-menu">
            <a href="{{ route('admin.banners.index') }}" class="nav-sub-item {{ request()->routeIs('admin.banners*') ? 'active' : '' }}">
              <i class="fas fa-images"></i><span>ব্যানার স্লাইডার</span>
            </a>
            <a href="{{ route('admin.offers') }}" class="nav-sub-item {{ request()->routeIs('admin.offers*') ? 'active' : '' }}">
              <i class="fas fa-tags"></i><span>অফার ও কুপন</span>
            </a>
            <a href="{{ route('admin.pixel') }}" class="nav-sub-item {{ request()->routeIs('admin.pixel*') ? 'active' : '' }}">
              <i class="fab fa-facebook"></i><span>Facebook Pixel</span>
            </a>
            <a href="{{ route('admin.reports') }}" class="nav-sub-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
              <i class="fas fa-chart-line"></i><span>রিপোর্ট ও অ্যানালিটিক্স</span>
            </a>
          </div>
        </div>
      </div>

      <!-- 3. ল্যান্ডিং পেজ -->
      <div class="nav-accordion-group">
        <button class="nav-accordion-toggle {{ $isLandingActive ? 'has-active-child' : '' }}" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menuLanding" 
                aria-expanded="{{ $isLandingActive ? 'true' : 'false' }}" 
                aria-controls="menuLanding">
          <div class="nav-group-title">
            <i class="fas fa-layer-group toggle-icon"></i>
            <span>ল্যান্ডিং পেজ</span>
          </div>
          <span class="nav-accordion-count">4</span>
          <i class="fas fa-chevron-down accordion-arrow"></i>
        </button>

        <div class="collapse {{ $isLandingActive ? 'show' : '' }}" id="menuLanding" data-bs-parent="#sidebarAccordion">
          <div class="nav-sub-menu">
            <a href="{{ route('admin.landingpage.index') }}" class="nav-sub-item {{ request()->routeIs('admin.landingpage.index') ? 'active' : '' }}">
              <i class="fas fa-table-list"></i><span>সকল ল্যান্ডিং পেজ</span>
            </a>
            <a href="{{ route('admin.landingpage.create') }}" class="nav-sub-item {{ request()->routeIs('admin.landingpage.create') ? 'active' : '' }}">
              <i class="fas fa-plus-circle"></i><span>নতুন ল্যান্ডিং পেজ</span>
            </a>
            <a href="{{ route('landingpage.jeans') }}" class="nav-sub-item" target="_blank">
              <i class="fas fa-external-link-alt"></i><span>লাইভ ল্যান্ডিং পেজ</span>
            </a>
            <a href="{{ route('home') }}" class="nav-sub-item" target="_blank">
              <i class="fas fa-globe"></i><span>মেইন ওয়েবসাইট</span>
            </a>
          </div>
        </div>
      </div>

      <!-- 4. সেটিংস -->
      <div class="nav-accordion-group">
        <button class="nav-accordion-toggle {{ $isSettingsActive ? 'has-active-child' : '' }}" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menuSettings" 
                aria-expanded="{{ $isSettingsActive ? 'true' : 'false' }}" 
                aria-controls="menuSettings">
          <div class="nav-group-title">
            <i class="fas fa-cogs toggle-icon"></i>
            <span>সেটিংস</span>
          </div>
          <span class="nav-accordion-count">6</span>
          <i class="fas fa-chevron-down accordion-arrow"></i>
        </button>

        <div class="collapse {{ $isSettingsActive ? 'show' : '' }}" id="menuSettings" data-bs-parent="#sidebarAccordion">
          <div class="nav-sub-menu">
            <a href="{{ route('admin.settings') }}" class="nav-sub-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
              <i class="fas fa-sliders-h"></i><span>সাইট সেটিংস</span>
            </a>
            <a href="{{ route('admin.product-types.index') }}" class="nav-sub-item {{ request()->routeIs('admin.product-types*') ? 'active' : '' }}">
              <i class="fas fa-shapes"></i><span>প্রোডাক্ট টাইপ</span>
            </a>
            <a href="{{ route('admin.product-categories.index') }}" class="nav-sub-item {{ request()->routeIs('admin.product-categories*') ? 'active' : '' }}">
              <i class="fas fa-sitemap"></i><span>প্রোডাক্ট ক্যাটাগরি</span>
            </a>
            <a href="{{ route('admin.product-sub-categories.index') }}" class="nav-sub-item {{ request()->routeIs('admin.product-sub-categories*') ? 'active' : '' }}">
              <i class="fas fa-network-wired"></i><span>প্রোডাক্ট সাব-ক্যাটাগরি</span>
            </a>
            <a href="{{ route('admin.product-colors.index') }}" class="nav-sub-item {{ request()->routeIs('admin.product-colors*') ? 'active' : '' }}">
              <i class="fas fa-palette"></i><span>প্রোডাক্ট কালার</span>
            </a>
            <a href="{{ route('admin.sizes.index') }}" class="nav-sub-item {{ request()->routeIs('admin.sizes*') ? 'active' : '' }}">
              <i class="fas fa-ruler-combined"></i><span>সাইজ</span>
            </a>
          </div>
        </div>
      </div>

      <!-- 5. প্রতিষ্ঠান সেটিংস -->
      <div class="nav-accordion-group">
        <button class="nav-accordion-toggle {{ $isOrgActive ? 'has-active-child' : '' }}" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menuOrg" 
                aria-expanded="{{ $isOrgActive ? 'true' : 'false' }}" 
                aria-controls="menuOrg">
          <div class="nav-group-title">
            <i class="fas fa-building toggle-icon"></i>
            <span>প্রতিষ্ঠান সেটিংস</span>
          </div>
          <span class="nav-accordion-count">1</span>
          <i class="fas fa-chevron-down accordion-arrow"></i>
        </button>

        <div class="collapse {{ $isOrgActive ? 'show' : '' }}" id="menuOrg" data-bs-parent="#sidebarAccordion">
          <div class="nav-sub-menu">
            <a href="{{ route('admin.orgsetup') }}" class="nav-sub-item {{ request()->routeIs('admin.orgsetup*') ? 'active' : '' }}">
              <i class="fas fa-store"></i><span>প্রতিষ্ঠান সেটাপ</span>
            </a>
          </div>
        </div>
      </div>

    </nav>

    <div class="sidebar-footer">
      <div class="d-flex align-items-center gap-2">
        <div class="admin-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
        <div>
          <div class="admin-name">{{ Auth::user()->name ?? 'Admin User' }}</div>
          <div class="admin-role">{{ Auth::user()->email ?? 'Super Admin' }}</div>
        </div>
      </div>
      <form action="{{ route('admin.logout') }}" method="POST" class="d-inline" id="adminLogoutForm">
        @csrf
        <button type="submit" class="btn-logout" title="লগআউট"><i class="fas fa-sign-out-alt"></i></button>
      </form>
    </div>
  </aside>
