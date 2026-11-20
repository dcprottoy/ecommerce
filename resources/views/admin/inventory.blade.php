@extends('admin.layouts.body')

@section('page_title', 'ইনভেন্টরি / স্টক')

@section('content')
    <!-- ════════════════ PAGE: INVENTORY ════════════════ -->
    <div class="page-content" id="page-inventory">
      <div class="card-panel">
        <div class="panel-header">
          <div class="panel-title"><i class="fas fa-warehouse me-2"></i>স্টক ইনভেন্টরি</div>
          <button class="btn btn-sm btn-success"><i class="fas fa-upload me-1"></i>স্টক আপডেট করুন</button>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-3">
            <div class="inv-stat-card">
              <div class="inv-stat-icon text-primary"><i class="fas fa-boxes"></i></div>
              <div>
                <div class="inv-stat-val">৪৮৭</div>
                <div class="inv-stat-label">মোট স্টক (পিস)</div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="inv-stat-card">
              <div class="inv-stat-icon text-warning"><i class="fas fa-exclamation-triangle"></i></div>
              <div>
                <div class="inv-stat-val">৩</div>
                <div class="inv-stat-label">লো স্টক প্রোডাক্ট</div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="inv-stat-card">
              <div class="inv-stat-icon text-danger"><i class="fas fa-times-circle"></i></div>
              <div>
                <div class="inv-stat-val">১</div>
                <div class="inv-stat-label">আউট অফ স্টক</div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="inv-stat-card">
              <div class="inv-stat-icon text-success"><i class="fas fa-check-circle"></i></div>
              <div>
                <div class="inv-stat-val">১২</div>
                <div class="inv-stat-label">ভ্যারিয়েন্ট মোট</div>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr><th>প্রোডাক্ট</th><th>সাইজ</th><th>কালার</th><th>বর্তমান স্টক</th><th>স্ট্যাটাস</th><th>শেষ আপডেট</th><th>অ্যাকশন</th></tr>
            </thead>
            <tbody>
              <tr><td>৪-ওয়ে স্ট্রেচ কম্বো</td><td>৩২</td><td>ব্লু</td><td><strong>৮৫</strong></td><td><span class="badge-status delivered">ইন স্টক</span></td><td>আজ, ৯:৩০ AM</td><td><button class="btn btn-xs btn-outline-primary">এডিট</button></td></tr>
              <tr><td>স্লিম ফিট ডেনিম</td><td>২৮</td><td>কালো</td><td><strong>৬২</strong></td><td><span class="badge-status delivered">ইন স্টক</span></td><td>গতকাল</td><td><button class="btn btn-xs btn-outline-primary">এডিট</button></td></tr>
              <tr><td>রেগুলার ফিট জিন্স</td><td>৩৬</td><td>নেভি</td><td><strong class="text-warning">৮</strong></td><td><span class="badge-status pending">লো স্টক</span></td><td>গতকাল</td><td><button class="btn btn-xs btn-outline-warning">রিস্টক</button></td></tr>
              <tr><td>স্কিনি ফিট জিন্স</td><td>৩৮</td><td>গ্রে</td><td><strong class="text-warning">৫</strong></td><td><span class="badge-status pending">লো স্টক</span></td><td>২ দিন আগে</td><td><button class="btn btn-xs btn-outline-warning">রিস্টক</button></td></tr>
              <tr><td>স্লিম ফিট ডেনিম</td><td>৩৮</td><td>ব্লু</td><td><strong class="text-danger">০</strong></td><td><span class="badge-status cancelled">আউট অফ স্টক</span></td><td>৩ দিন আগে</td><td><button class="btn btn-xs btn-outline-danger">রিস্টক</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div><!-- /inventory -->
@endsection
