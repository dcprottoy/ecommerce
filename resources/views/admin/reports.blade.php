@extends('admin.layouts.body')

@section('page_title', 'রিপোর্ট ও অ্যানালিটিক্স')

@section('content')
    <!-- ════════════════ PAGE: REPORTS ════════════════ -->
    <div class="page-content" id="page-reports">
      <div class="row g-4">
        <div class="col-12">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-chart-line me-2"></i>মাসিক বিক্রয় রিপোর্ট</div>
              <div class="d-flex gap-2">
                <select class="form-select form-select-sm" style="width:120px">
                  <option>২০২৬</option><option>২০২৫</option>
                </select>
                <button class="btn btn-sm btn-outline-success"><i class="fas fa-download me-1"></i>Export</button>
              </div>
            </div>
            <div class="chart-wrapper">
              <canvas id="monthlyChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-map-marker-alt me-2"></i>জেলা অনুযায়ী অর্ডার</div>
            </div>
            <div class="district-list">
              <div class="district-item"><span>ঢাকা</span><div class="dist-bar-wrap"><div class="dist-bar" style="width:85%"></div></div><span>১৮৭</span></div>
              <div class="district-item"><span>চট্টগ্রাম</span><div class="dist-bar-wrap"><div class="dist-bar" style="width:45%"></div></div><span>৬৪</span></div>
              <div class="district-item"><span>সিলেট</span><div class="dist-bar-wrap"><div class="dist-bar" style="width:28%"></div></div><span>৩২</span></div>
              <div class="district-item"><span>রাজশাহী</span><div class="dist-bar-wrap"><div class="dist-bar" style="width:18%"></div></div><span>২১</span></div>
              <div class="district-item"><span>খুলনা</span><div class="dist-bar-wrap"><div class="dist-bar" style="width:14%"></div></div><span>১৫</span></div>
              <div class="district-item"><span>অন্যান্য</span><div class="dist-bar-wrap"><div class="dist-bar" style="width:8%"></div></div><span>৯</span></div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card-panel">
            <div class="panel-header">
              <div class="panel-title"><i class="fas fa-ruler me-2"></i>সাইজ অনুযায়ী বিক্রয়</div>
            </div>
            <div class="size-chart-wrapper">
              <canvas id="sizeChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /reports -->

    <script>
      document.addEventListener('DOMContentLoaded', () => {
        if (typeof initMonthlyChart === 'function') {
          initMonthlyChart();
        }
      });
    </script>
@endsection
