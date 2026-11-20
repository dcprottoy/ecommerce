@extends('admin.layouts.body')

@section('page_title', 'অর্ডার ম্যানেজমেন্ট')

@section('content')
    <!-- ════════════════ PAGE: ORDERS ════════════════ -->
    <div class="page-content" id="page-orders">
      <div class="card-panel">
        <div class="panel-header flex-wrap gap-2">
          <div class="panel-title"><i class="fas fa-shopping-bag me-2"></i>সকল অর্ডার</div>
          <div class="d-flex gap-2 flex-wrap">
            <input type="text" class="form-control form-control-sm" placeholder="অর্ডার ID / নাম / ফোন খুঁজুন..." style="width:220px" oninput="filterOrders(this.value)">
            <select class="form-select form-select-sm" style="width:150px" onchange="filterByStatus(this.value)">
              <option value="">সব স্ট্যাটাস</option>
              <option>পেন্ডিং</option>
              <option>শিপমেন্টে</option>
              <option>ডেলিভারড</option>
              <option>ক্যান্সেলড</option>
            </select>
            <button class="btn btn-sm btn-primary" onclick="openOrderModal()"><i class="fas fa-plus me-1"></i>নতুন অর্ডার</button>
          </div>
        </div>
        <!-- Order Status Tabs -->
        <div class="order-tabs mb-3">
          <button class="otab active" onclick="setOrderTab(this,'')">সব <span class="tab-count">328</span></button>
          <button class="otab" onclick="setOrderTab(this,'পেন্ডিং')">পেন্ডিং <span class="tab-count">47</span></button>
          <button class="otab" onclick="setOrderTab(this,'শিপমেন্টে')">শিপমেন্টে <span class="tab-count">78</span></button>
          <button class="otab" onclick="setOrderTab(this,'ডেলিভারড')">ডেলিভারড <span class="tab-count">183</span></button>
          <button class="otab" onclick="setOrderTab(this,'ক্যান্সেলড')">ক্যান্সেলড <span class="tab-count">20</span></button>
        </div>
        <div class="table-responsive">
          <table class="admin-table" id="ordersTable">
            <thead>
              <tr>
                <th><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
                <th>অর্ডার ID</th>
                <th>কাস্টমার</th>
                <th>ফোন</th>
                <th>প্রোডাক্ট</th>
                <th>পরিমাণ</th>
                <th>মূল্য</th>
                <th>তারিখ</th>
                <th>স্ট্যাটাস</th>
                <th>অ্যাকশন</th>
              </tr>
            </thead>
            <tbody id="ordersTbody">
              <!-- dynamically filled by JS -->
            </tbody>
          </table>
        </div>
        <div class="pagination-wrap" id="ordersPagination"></div>
      </div>

      <!-- Order Detail Modal -->
      <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content admin-modal">
            <div class="modal-header">
              <h5 class="modal-title"><i class="fas fa-shopping-bag me-2"></i><span id="modalOrderTitle">নতুন অর্ডার</span></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">কাস্টমারের নাম *</label>
                  <input type="text" class="form-control" id="oName" placeholder="পূর্ণ নাম">
                </div>
                <div class="col-md-6">
                  <label class="form-label">ফোন নম্বর *</label>
                  <input type="text" class="form-control" id="oPhone" placeholder="01XXXXXXXXX">
                </div>
                <div class="col-12">
                  <label class="form-label">ডেলিভারি ঠিকানা *</label>
                  <textarea class="form-control" id="oAddress" rows="2" placeholder="বাসা নং, রাস্তা, এলাকা, জেলা"></textarea>
                </div>
                <div class="col-md-4">
                  <label class="form-label">প্রোডাক্ট</label>
                  <select class="form-select" id="oProduct">
                    <option>৪-ওয়ে স্ট্রেচ কম্বো (৩ পিস)</option>
                    <option>স্লিম ফিট ব্লু ডেনিম</option>
                    <option>রেগুলার ফিট কালো জিন্স</option>
                    <option>স্কিনি ফিট নেভি ব্লু</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <label class="form-label">সাইজ</label>
                  <select class="form-select" id="oSize">
                    <option>২৮</option><option>৩০</option><option>৩২</option>
                    <option>৩৪</option><option>৩৬</option><option>৩৮</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <label class="form-label">কালার</label>
                  <select class="form-select" id="oColor">
                    <option>ব্লু</option><option>কালো</option><option>নেভি</option><option>গ্রে</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <label class="form-label">পরিমাণ</label>
                  <input type="number" class="form-control" id="oQty" value="1" min="1">
                </div>
                <div class="col-md-2">
                  <label class="form-label">মূল্য (৳)</label>
                  <input type="number" class="form-control" id="oPrice" placeholder="1850">
                </div>
                <div class="col-md-6">
                  <label class="form-label">স্ট্যাটাস</label>
                  <select class="form-select" id="oStatus">
                    <option>পেন্ডিং</option><option>শিপমেন্টে</option>
                    <option>ডেলিভারড</option><option>ক্যান্সেলড</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">নোট (ঐচ্ছিক)</label>
                  <input type="text" class="form-control" id="oNote" placeholder="যেকোনো বিশেষ নির্দেশনা">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
              <button class="btn btn-primary" onclick="saveOrder()"><i class="fas fa-save me-1"></i>সেভ করুন</button>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /orders -->

    <script>
      window.initialOrders = @json($formattedOrders ?? []);
      document.addEventListener('DOMContentLoaded', () => {
        if (typeof initOrdersTable === 'function') {
          if (window.initialOrders && window.initialOrders.length > 0) {
            allOrders = window.initialOrders;
            filteredOrders = [...allOrders];
          }
          initOrdersTable();
        }
      });
    </script>
@endsection
