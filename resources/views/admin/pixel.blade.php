@extends('admin.layouts.body')

@section('page_title', 'Facebook Pixel')

@section('content')
    <!-- ════════════════ PAGE: FACEBOOK PIXEL ════════════════ -->
    <div class="page-content" id="page-pixel">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fab fa-facebook me-2 text-primary"></i>Facebook Pixel সেটিংস</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Pixel ID</label>
              <div class="input-group">
                <input type="text" class="form-control" id="pixelId" value="YOUR_PIXEL_ID" placeholder="1234567890123">
                <button class="btn btn-primary" onclick="savePixel()">সেভ করুন</button>
              </div>
              <div class="form-text">Facebook Ads Manager > Events Manager থেকে Pixel ID কপি করুন।</div>
            </div>
            <hr>
            <div class="mb-3">
              <label class="form-label fw-semibold">ইভেন্ট ট্র্যাকিং</label>
              <div class="pixel-event-list">
                <div class="pixel-event-item">
                  <div>
                    <div class="fw-semibold">PageView</div>
                    <div class="text-muted small">পেজ লোড হলে ট্র্যাক করবে</div>
                  </div>
                  <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </div>
                <div class="pixel-event-item">
                  <div>
                    <div class="fw-semibold">ViewContent</div>
                    <div class="text-muted small">প্রোডাক্ট দেখলে ট্র্যাক করবে</div>
                  </div>
                  <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </div>
                <div class="pixel-event-item">
                  <div>
                    <div class="fw-semibold">AddToCart</div>
                    <div class="text-muted small">কার্টে যোগ করলে ট্র্যাক করবে</div>
                  </div>
                  <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </div>
                <div class="pixel-event-item">
                  <div>
                    <div class="fw-semibold">InitiateCheckout</div>
                    <div class="text-muted small">চেকআউট শুরু করলে ট্র্যাক করবে</div>
                  </div>
                  <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </div>
                <div class="pixel-event-item">
                  <div>
                    <div class="fw-semibold">Purchase</div>
                    <div class="text-muted small">অর্ডার কমপ্লিট হলে ট্র্যাক করবে</div>
                  </div>
                  <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" checked>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-chart-bar me-2"></i>Pixel পারফর্মেন্স (এই সপ্তাহ)</div>
            </div>
            <div class="pixel-stats-grid">
              <div class="pixel-stat"><div class="pstat-val">৩,৪৫২</div><div class="pstat-label">PageView</div></div>
              <div class="pixel-stat"><div class="pstat-val">১,৮৭৬</div><div class="pstat-label">ViewContent</div></div>
              <div class="pixel-stat"><div class="pstat-val">৪৮৩</div><div class="pstat-label">AddToCart</div></div>
              <div class="pixel-stat"><div class="pstat-val">২২৮</div><div class="pstat-label">InitiateCheckout</div></div>
              <div class="pixel-stat"><div class="pstat-val">৮৭</div><div class="pstat-label">Purchase</div></div>
              <div class="pixel-stat highlight"><div class="pstat-val">২.৫২%</div><div class="pstat-label">Conversion Rate</div></div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /pixel -->
@endsection
