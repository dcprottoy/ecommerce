@extends('admin.layouts.body')

@section('page_title', 'প্রোডাক্ট ম্যানেজমেন্ট')

@section('content')
    <!-- ════════════════ PAGE: PRODUCTS ════════════════ -->
    <div class="page-content" id="page-products">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="panel-title"><i class="fas fa-box-open me-2"></i>প্রোডাক্ট ম্যানেজমেন্ট</div>
        <button class="btn btn-primary" onclick="openProductModal()"><i class="fas fa-plus me-1"></i>নতুন প্রোডাক্ট যোগ করুন</button>
      </div>
      <div class="row g-4" id="productGrid">
        <!-- filled by JS -->
      </div>

      <!-- Product Modal -->
      <div class="modal fade" id="productModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content admin-modal">
            <div class="modal-header">
              <h5 class="modal-title"><i class="fas fa-box-open me-2"></i><span id="productModalTitle">নতুন প্রোডাক্ট</span></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="form-label">প্রোডাক্ট নাম *</label>
                  <input type="text" class="form-control" id="pName" placeholder="যেমন: ৪-ওয়ে স্ট্রেচ স্লিম ফিট জিন্স">
                </div>
                <div class="col-md-4">
                  <label class="form-label">SKU</label>
                  <input type="text" class="form-control" id="pSku" placeholder="DC-001">
                </div>
                <div class="col-md-4">
                  <label class="form-label">মূল মূল্য (৳)</label>
                  <input type="number" class="form-control" id="pMrp" placeholder="2500">
                </div>
                <div class="col-md-4">
                  <label class="form-label">বিক্রয় মূল্য (৳) *</label>
                  <input type="number" class="form-control" id="pPrice" placeholder="1850">
                </div>
                <div class="col-md-4">
                  <label class="form-label">স্টক পরিমাণ</label>
                  <input type="number" class="form-control" id="pStock" placeholder="100">
                </div>
                <div class="col-12">
                  <label class="form-label">ক্যাটাগরি</label>
                  <div class="d-flex flex-wrap gap-2">
                    <label class="form-check-label badge-check"><input type="checkbox" checked> স্লিম ফিট</label>
                    <label class="form-check-label badge-check"><input type="checkbox"> রেগুলার ফিট</label>
                    <label class="form-check-label badge-check"><input type="checkbox"> স্কিনি ফিট</label>
                    <label class="form-check-label badge-check"><input type="checkbox"> কম্বো অফার</label>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label">উপলব্ধ সাইজ</label>
                  <div class="d-flex flex-wrap gap-2">
                    <label class="badge-check"><input type="checkbox" checked> ২৮</label>
                    <label class="badge-check"><input type="checkbox" checked> ৩০</label>
                    <label class="badge-check"><input type="checkbox" checked> ৩২</label>
                    <label class="badge-check"><input type="checkbox" checked> ৩৪</label>
                    <label class="badge-check"><input type="checkbox" checked> ৩৬</label>
                    <label class="badge-check"><input type="checkbox" checked> ৩৮</label>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label">বিবরণ</label>
                  <textarea class="form-control" id="pDesc" rows="3" placeholder="প্রোডাক্ট সম্পর্কে সংক্ষিপ্ত বিবরণ..."></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label">প্রোডাক্ট ইমেজ URL</label>
                  <input type="text" class="form-control" id="pImg" placeholder="https://...">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
              <button class="btn btn-primary" onclick="saveProduct()"><i class="fas fa-save me-1"></i>সেভ করুন</button>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /products -->

    <script>
      document.addEventListener('DOMContentLoaded', () => {
        if (typeof initProductGrid === 'function') {
          initProductGrid();
        }
      });
    </script>
@endsection
