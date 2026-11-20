@extends('admin.layouts.body')

@section('page_title', 'অফার ও কুপন')

@section('content')
    <!-- ════════════════ PAGE: OFFERS ════════════════ -->
    <div class="page-content" id="page-offers">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-tags me-2"></i>সক্রিয় অফার</div>
              <button class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i>নতুন অফার</button>
            </div>
            <div class="offer-list">
              <div class="offer-item">
                <div class="offer-badge"><i class="fas fa-bolt"></i> ফ্ল্যাশ সেল</div>
                <div class="offer-name">৩ পিস কম্বো মেগা অফার</div>
                <div class="offer-desc">৩ পিস কিনলে ফ্রি ডেলিভারি + ১টি লেদার বেল্ট উপহার</div>
                <div class="offer-meta">মেয়াদ: ১৫ নভেম্বর ২০২৬ পর্যন্ত</div>
                <div class="d-flex gap-2 mt-2">
                  <span class="badge-status delivered">সক্রিয়</span>
                  <button class="btn btn-xs btn-outline-primary">এডিট</button>
                  <button class="btn btn-xs btn-outline-danger">বন্ধ করুন</button>
                </div>
              </div>
              <div class="offer-item">
                <div class="offer-badge offer-badge-green"><i class="fas fa-truck"></i> ফ্রি ডেলিভারি</div>
                <div class="offer-name">৫০০+ টাকায় ফ্রি শিপিং</div>
                <div class="offer-desc">ঢাকার মধ্যে ৫০০ টাকার উপরে অর্ডারে ফ্রি হোম ডেলিভারি</div>
                <div class="offer-meta">মেয়াদ: চলমান</div>
                <div class="d-flex gap-2 mt-2">
                  <span class="badge-status delivered">সক্রিয়</span>
                  <button class="btn btn-xs btn-outline-primary">এডিট</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-percent me-2"></i>কুপন কোড ম্যানেজার</div>
              <button class="btn btn-sm btn-success"><i class="fas fa-plus me-1"></i>নতুন কুপন</button>
            </div>
            <div class="table-responsive">
              <table class="admin-table">
                <thead><tr><th>কোড</th><th>ছাড়</th><th>ব্যবহার</th><th>মেয়াদ</th><th>স্ট্যাটাস</th></tr></thead>
                <tbody>
                  <tr><td><code class="coupon-code">DENIM20</code></td><td>২০%</td><td>৪৫/১০০</td><td>৩০ নভে.</td><td><span class="badge-status delivered">সক্রিয়</span></td></tr>
                  <tr><td><code class="coupon-code">EID50</code></td><td>৳ ৫০</td><td>১২০/২০০</td><td>৩১ ডিসে.</td><td><span class="badge-status delivered">সক্রিয়</span></td></tr>
                  <tr><td><code class="coupon-code">NEWCUST</code></td><td>১৫%</td><td>৮৭/৫০০</td><td>চলমান</td><td><span class="badge-status delivered">সক্রিয়</span></td></tr>
                  <tr><td><code class="coupon-code">SUMMER22</code></td><td>২২%</td><td>৩০০/৩০০</td><td>মেয়াদ শেষ</td><td><span class="badge-status cancelled">মেয়াদ শেষ</span></td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /offers -->
@endsection
