@extends('admin.layouts.body')
@section('page_title', 'ড্যাশবোর্ড')
@section('content')
<!-- ════════════════ PAGE: DASHBOARD ════════════════ -->
    <div class="page-content" id="page-dashboard">

      <!-- KPI STAT CARDS -->
      <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
          <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-info">
              <div class="stat-value">৩২৮</div>
              <div class="stat-label">মোট অর্ডার (এই মাস)</div>
              <div class="stat-change positive"><i class="fas fa-arrow-up"></i> ১৮% বৃদ্ধি</div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-md-6">
          <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-taka-sign"></i></div>
            <div class="stat-info">
              <div class="stat-value">৳ ৪,৬২,৫৫০</div>
              <div class="stat-label">মোট রেভিনিউ (এই মাস)</div>
              <div class="stat-change positive"><i class="fas fa-arrow-up"></i> ২৩% বৃদ্ধি</div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-md-6">
          <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
              <div class="stat-value">৪৭</div>
              <div class="stat-label">পেন্ডিং অর্ডার</div>
              <div class="stat-change negative"><i class="fas fa-exclamation-circle"></i> এখনই প্রসেস করুন</div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-md-6">
          <div class="stat-card stat-danger">
            <div class="stat-icon"><i class="fas fa-undo"></i></div>
            <div class="stat-info">
              <div class="stat-value">৮</div>
              <div class="stat-label">রিটার্ন / এক্সচেঞ্জ</div>
              <div class="stat-change neutral"><i class="fas fa-minus"></i> গত মাসের মতো</div>
            </div>
          </div>
        </div>
      </div>

      <!-- CHARTS ROW -->
      <div class="row g-4 mb-4">
        <div class="col-xl-8">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-chart-area me-2"></i>সাপ্তাহিক অর্ডার ও বিক্রয় রিপোর্ট</div>
              <div class="panel-actions">
                <select class="form-select form-select-sm" style="width:120px">
                  <option>এই সপ্তাহ</option>
                  <option>এই মাস</option>
                  <option>গত ৩ মাস</option>
                </select>
              </div>
            </div>
            <div class="chart-wrapper">
              <canvas id="salesChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="card-panel h-100">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-chart-pie me-2"></i>অর্ডার স্ট্যাটাস</div>
            </div>
            <div class="chart-wrapper" style="max-height:220px">
              <canvas id="statusChart"></canvas>
            </div>
            <div class="donut-legend mt-3">
              <div class="legend-item"><span class="dot dot-success"></span> ডেলিভারড (১৮৩)</div>
              <div class="legend-item"><span class="dot dot-primary"></span> শিপমেন্টে (৭৮)</div>
              <div class="legend-item"><span class="dot dot-warning"></span> পেন্ডিং (৪৭)</div>
              <div class="legend-item"><span class="dot dot-danger"></span> ক্যান্সেলড (২০)</div>
            </div>
          </div>
        </div>
      </div>

      <!-- BOTTOM ROW: Recent Orders + Top Products -->
      <div class="row g-4">
        <div class="col-xl-7">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-list-alt me-2"></i>সাম্প্রতিক অর্ডার</div>
              <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-primary">সব দেখুন</a>
            </div>
            <div class="table-responsive">
              <table class="admin-table">
                <thead>
                  <tr>
                    <th>অর্ডার ID</th>
                    <th>কাস্টমার</th>
                    <th>প্রোডাক্ট</th>
                    <th>মূল্য</th>
                    <th>স্ট্যাটাস</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><span class="order-id">#DC-1084</span></td>
                    <td><div class="cust-cell"><div class="cust-av">রা</div>রাহেলা বেগম</div></td>
                    <td>স্লিম ফিট (কালো, ৩২)</td>
                    <td>৳ ৩,৫০০</td>
                    <td><span class="badge-status pending">পেন্ডিং</span></td>
                    <td><button class="btn-action"><i class="fas fa-eye"></i></button></td>
                  </tr>
                  <tr>
                    <td><span class="order-id">#DC-1083</span></td>
                    <td><div class="cust-cell"><div class="cust-av">তা</div>তানভীর আহমেদ</div></td>
                    <td>রেগুলার ফিট কম্বো (৩ পিস)</td>
                    <td>৳ ৬,৫০০</td>
                    <td><span class="badge-status shipped">শিপমেন্টে</span></td>
                    <td><button class="btn-action"><i class="fas fa-eye"></i></button></td>
                  </tr>
                  <tr>
                    <td><span class="order-id">#DC-1082</span></td>
                    <td><div class="cust-cell"><div class="cust-av">সা</div>সাবরিনা ইসলাম</div></td>
                    <td>স্ট্রেচেবল স্কিনি (নেভি, ২৮)</td>
                    <td>৳ ১,৮৫০</td>
                    <td><span class="badge-status delivered">ডেলিভারড</span></td>
                    <td><button class="btn-action"><i class="fas fa-eye"></i></button></td>
                  </tr>
                  <tr>
                    <td><span class="order-id">#DC-1081</span></td>
                    <td><div class="cust-cell"><div class="cust-av">মা</div>মাহমুদুল হাসান</div></td>
                    <td>ব্লু ডেনিম রেগুলার (৩৪)</td>
                    <td>৳ ১,৬৫০</td>
                    <td><span class="badge-status delivered">ডেলিভারড</span></td>
                    <td><button class="btn-action"><i class="fas fa-eye"></i></button></td>
                  </tr>
                  <tr>
                    <td><span class="order-id">#DC-1080</span></td>
                    <td><div class="cust-cell"><div class="cust-av">না</div>নাসরিন আক্তার</div></td>
                    <td>কম্বো অফার ৩ পিস + বেল্ট</td>
                    <td>৳ ৬,৫০০</td>
                    <td><span class="badge-status cancelled">ক্যান্সেলড</span></td>
                    <td><button class="btn-action"><i class="fas fa-eye"></i></button></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-xl-5">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-fire me-2 text-warning"></i>সেরা বিক্রিত প্রোডাক্ট</div>
            </div>
            <div class="product-rank-list">
              <div class="product-rank-item">
                <div class="rank-num rank-gold">১</div>
                <div class="rank-img"><i class="fas fa-vest-patches"></i></div>
                <div class="rank-info">
                  <div class="rank-name">৪-ওয়ে স্ট্রেচ কম্বো (৩ পিস)</div>
                  <div class="rank-meta">১৩২ বিক্রি · ৳ ৬,৫০০</div>
                </div>
                <div class="rank-bar-wrap">
                  <div class="rank-bar" style="width:92%"></div>
                </div>
              </div>
              <div class="product-rank-item">
                <div class="rank-num rank-silver">২</div>
                <div class="rank-img"><i class="fas fa-vest-patches"></i></div>
                <div class="rank-info">
                  <div class="rank-name">স্লিম ফিট ব্লু ডেনিম</div>
                  <div class="rank-meta">৮৭ বিক্রি · ৳ ১,৮৫০</div>
                </div>
                <div class="rank-bar-wrap">
                  <div class="rank-bar" style="width:62%"></div>
                </div>
              </div>
              <div class="product-rank-item">
                <div class="rank-num rank-bronze">৩</div>
                <div class="rank-img"><i class="fas fa-vest-patches"></i></div>
                <div class="rank-info">
                  <div class="rank-name">রেগুলার ফিট কালো জিন্স</div>
                  <div class="rank-meta">৬৪ বিক্রি · ৳ ১,৬৫০</div>
                </div>
                <div class="rank-bar-wrap">
                  <div class="rank-bar" style="width:46%"></div>
                </div>
              </div>
              <div class="product-rank-item">
                <div class="rank-num">৪</div>
                <div class="rank-img"><i class="fas fa-vest-patches"></i></div>
                <div class="rank-info">
                  <div class="rank-name">স্কিনি ফিট নেভি ব্লু</div>
                  <div class="rank-meta">৩৮ বিক্রি · ৳ ১,৮৫০</div>
                </div>
                <div class="rank-bar-wrap">
                  <div class="rank-bar" style="width:28%"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /dashboard -->
@endsection
