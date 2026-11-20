@extends('admin.layouts.body')

@section('page_title', 'কাস্টমার লিস্ট')

@section('content')
    <!-- ════════════════ PAGE: CUSTOMERS ════════════════ -->
    <div class="page-content" id="page-customers">
      <div class="card-panel">
        <div class="panel-header flex-wrap gap-2">
          <div class="panel-title"><i class="fas fa-users me-2"></i>কাস্টমার লিস্ট</div>
          <input type="text" class="form-control form-control-sm" placeholder="নাম বা ফোন দিয়ে খুঁজুন..." style="width:240px">
        </div>
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr><th>কাস্টমার</th><th>ফোন</th><th>জেলা</th><th>মোট অর্ডার</th><th>মোট খরচ</th><th>শেষ অর্ডার</th><th>অ্যাকশন</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><div class="cust-cell"><div class="cust-av">তা</div>তানভীর আহমেদ</div></td>
                <td>01711-234567</td><td>ঢাকা</td>
                <td><strong>৫</strong></td><td>৳ ১৮,৫০০</td><td>আজ</td>
                <td><button class="btn btn-xs btn-outline-primary">বিস্তারিত</button></td>
              </tr>
              <tr>
                <td><div class="cust-cell"><div class="cust-av">রা</div>রাহেলা বেগম</div></td>
                <td>01812-345678</td><td>চট্টগ্রাম</td>
                <td><strong>৩</strong></td><td>৳ ৯,৮৫০</td><td>গতকাল</td>
                <td><button class="btn btn-xs btn-outline-primary">বিস্তারিত</button></td>
              </tr>
              <tr>
                <td><div class="cust-cell"><div class="cust-av">মা</div>মাহমুদুল হাসান</div></td>
                <td>01912-456789</td><td>সিলেট</td>
                <td><strong>২</strong></td><td>৳ ৩,৩০০</td><td>২ দিন আগে</td>
                <td><button class="btn btn-xs btn-outline-primary">বিস্তারিত</button></td>
              </tr>
              <tr>
                <td><div class="cust-cell"><div class="cust-av">সা</div>সাবরিনা ইসলাম</div></td>
                <td>01611-567890</td><td>রাজশাহী</td>
                <td><strong>১</strong></td><td>৳ ১,৮৫০</td><td>৩ দিন আগে</td>
                <td><button class="btn btn-xs btn-outline-primary">বিস্তারিত</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div><!-- /customers -->
@endsection
