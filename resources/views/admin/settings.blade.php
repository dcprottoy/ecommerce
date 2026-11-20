@extends('admin.layouts.body')

@section('page_title', 'সাইট সেটিংস')

@section('content')
    <!-- ════════════════ PAGE: SETTINGS ════════════════ -->
    <div class="page-content" id="page-settings">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-store me-2"></i>স্টোর তথ্য</div></div>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">স্টোরের নাম</label>
                <input type="text" class="form-control" value="DenimCraft BD">
              </div>
              <div class="col-md-6">
                <label class="form-label">হটলাইন নম্বর</label>
                <input type="text" class="form-control" value="01711-123456">
              </div>
              <div class="col-md-6">
                <label class="form-label">WhatsApp নম্বর</label>
                <input type="text" class="form-control" value="01711-123456">
              </div>
              <div class="col-12">
                <label class="form-label">ঠিকানা</label>
                <textarea class="form-control" rows="2">ঢাকা, বাংলাদেশ</textarea>
              </div>
              <div class="col-12">
                <label class="form-label">অফিস সময়</label>
                <input type="text" class="form-control" value="সকাল ৯টা – রাত ৯টা (প্রতিদিন)">
              </div>
              <div class="col-12">
                <button class="btn btn-primary"><i class="fas fa-save me-1"></i>সেভ করুন</button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-truck me-2"></i>ডেলিভারি সেটিংস</div></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">ঢাকার মধ্যে ডেলিভারি চার্জ (৳)</label>
                <input type="number" class="form-control" value="60">
              </div>
              <div class="col-md-6">
                <label class="form-label">ঢাকার বাইরে ডেলিভারি চার্জ (৳)</label>
                <input type="number" class="form-control" value="120">
              </div>
              <div class="col-12">
                <label class="form-label">ফ্রি ডেলিভারির শর্ত</label>
                <input type="text" class="form-control" value="৩ পিস বা তার বেশি কম্বো অর্ডারে">
              </div>
              <div class="col-12">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" checked>
                  <label class="form-check-label">ক্যাশ অন ডেলিভারি (COD) চালু আছে</label>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label">ডেলিভারি সময়কাল</label>
                <input type="text" class="form-control" value="ঢাকা ১-২ দিন | ঢাকার বাইরে ২-৪ দিন">
              </div>
              <div class="col-12">
                <button class="btn btn-primary"><i class="fas fa-save me-1"></i>সেভ করুন</button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-clock me-2"></i>অফার কাউন্টডাউন টাইমার</div></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">টাইমার রিসেট প্রতি (ঘণ্টা)</label>
                <input type="number" class="form-control" value="6">
              </div>
              <div class="col-md-6">
                <label class="form-label">টাইমার স্টাইল</label>
                <select class="form-select">
                  <option>জরুরি (লাল)</option><option>সাধারণ (নীল)</option>
                </select>
              </div>
              <div class="col-12">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" checked>
                  <label class="form-check-label">কাউন্টডাউন টাইমার দেখান</label>
                </div>
              </div>
              <div class="col-12">
                <button class="btn btn-primary"><i class="fas fa-save me-1"></i>সেভ করুন</button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-panel">
            <div class="panel-header"><div class="panel-title"><i class="fas fa-shield-alt me-2"></i>সিকিউরিটি</div></div>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">বর্তমান পাসওয়ার্ড</label>
                <input type="password" class="form-control" placeholder="••••••••">
              </div>
              <div class="col-12">
                <label class="form-label">নতুন পাসওয়ার্ড</label>
                <input type="password" class="form-control" placeholder="••••••••">
              </div>
              <div class="col-12">
                <label class="form-label">নতুন পাসওয়ার্ড নিশ্চিত করুন</label>
                <input type="password" class="form-control" placeholder="••••••••">
              </div>
              <div class="col-12">
                <button class="btn btn-warning"><i class="fas fa-key me-1"></i>পাসওয়ার্ড পরিবর্তন করুন</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /settings -->
@endsection
