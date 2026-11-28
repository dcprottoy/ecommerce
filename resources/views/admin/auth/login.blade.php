<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $orgSetup->org_name ?? 'DenimCraft BD' }} — অ্যাডমিন অথেনটিকেশন</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    /* ══════════════════════════════════════════
       RESET & BASE
    ══════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --primary:   #1a56db;
      --primary-d: #1343b0;
      --primary-l: #eff6ff;
      --dark:      #0f172a;
      --dark2:     #1e293b;
      --dark3:     #334155;
      --success:   #10b981;
      --danger:    #ef4444;
      --warning:   #f59e0b;
      --radius:    16px;
      --radius-sm: 10px;
      --shadow:    0 20px 60px rgba(0,0,0,.18);
      --font-bn:   'Hind Siliguri', sans-serif;
      --font-en:   'Outfit', sans-serif;
      --transition: .25s cubic-bezier(.4,0,.2,1);
    }

    html, body {
      height: 100%;
      font-family: var(--font-bn);
      background: var(--dark);
      overflow-x: hidden;
    }

    /* ══════════════════════════════════════════
       ANIMATED BACKGROUND
    ══════════════════════════════════════════ */
    .bg-scene {
      position: fixed;
      inset: 0;
      z-index: 0;
      overflow: hidden;
    }

    /* Gradient mesh */
    .bg-scene::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 10% 20%, rgba(26,86,219,.35) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 90% 80%, rgba(16,185,129,.18) 0%, transparent 60%),
        radial-gradient(ellipse 70% 70% at 50% 50%, rgba(15,23,42,.95) 0%, #0f172a 100%);
    }

    /* Floating denim shapes */
    .shape {
      position: absolute;
      border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
      opacity: .06;
      animation: floatShape 12s ease-in-out infinite;
    }
    .shape-1 { width: 480px; height: 480px; background: var(--primary); top: -120px; left: -120px; animation-delay: 0s; }
    .shape-2 { width: 360px; height: 360px; background: var(--success); bottom: -80px; right: -80px; animation-delay: -4s; border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
    .shape-3 { width: 240px; height: 240px; background: var(--warning); top: 50%; right: 15%; animation-delay: -8s; border-radius: 50%; opacity: .04; }

    @keyframes floatShape {
      0%,100% { transform: translateY(0) rotate(0deg) scale(1); }
      33%      { transform: translateY(-30px) rotate(8deg) scale(1.04); }
      66%      { transform: translateY(20px) rotate(-5deg) scale(.97); }
    }

    /* Grid overlay */
    .bg-grid {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(26,86,219,.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(26,86,219,.06) 1px, transparent 1px);
      background-size: 48px 48px;
    }

    /* Floating particles */
    .particle {
      position: absolute;
      width: 4px; height: 4px;
      background: rgba(26,86,219,.5);
      border-radius: 50%;
      animation: drift linear infinite;
    }

    @keyframes drift {
      0%   { transform: translateY(100vh) translateX(0); opacity: 0; }
      10%  { opacity: 1; }
      90%  { opacity: 1; }
      100% { transform: translateY(-100px) translateX(60px); opacity: 0; }
    }

    /* ══════════════════════════════════════════
       SPLIT LAYOUT
    ══════════════════════════════════════════ */
    .login-wrapper {
      position: relative;
      z-index: 10;
      display: flex;
      align-items: stretch;
      min-height: 100vh;
    }

    /* ═══ LEFT PANEL (Brand) ═══ */
    .brand-panel {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      padding: 60px 64px;
      position: relative;
      overflow: hidden;
    }

    .brand-panel-inner { max-width: 420px; }

    .brand-logo-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 48px;
    }
    .brand-logo-icon {
      width: 54px; height: 54px;
      background: var(--primary);
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 24px;
      color: #fff;
      box-shadow: 0 8px 24px rgba(26,86,219,.4);
      overflow: hidden;
    }
    .brand-logo-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .brand-logo-text { font-family: var(--font-en); }
    .brand-logo-name { font-size: 22px; font-weight: 800; color: #fff; line-height: 1.1; }
    .brand-logo-sub  { font-size: 12px; color: rgba(255,255,255,.4); font-weight: 500; letter-spacing: .05em; text-transform: uppercase; }

    .brand-headline {
      font-size: 42px;
      font-weight: 800;
      color: #fff;
      line-height: 1.2;
      margin-bottom: 20px;
      letter-spacing: -.02em;
    }
    .brand-headline span {
      background: linear-gradient(135deg, #60a5fa, #34d399);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .brand-desc {
      font-size: 15px;
      color: rgba(255,255,255,.5);
      line-height: 1.7;
      margin-bottom: 44px;
    }

    /* Stats row */
    .brand-stats {
      display: flex;
      gap: 28px;
    }
    .bstat {
      text-align: left;
    }
    .bstat-val   { font-family: var(--font-en); font-size: 28px; font-weight: 900; color: #fff; line-height: 1; }
    .bstat-label { font-size: 12px; color: rgba(255,255,255,.4); margin-top: 4px; font-weight: 500; }

    /* Decorative denim tag visual */
    .denim-preview {
      position: absolute;
      bottom: 40px;
      right: -20px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      pointer-events: none;
    }
    .denim-tag {
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: 12px;
      padding: 10px 16px;
      display: flex;
      align-items: center;
      gap: 10px;
      backdrop-filter: blur(8px);
      animation: slideInTag .6s ease both;
    }
    .denim-tag:nth-child(2) { animation-delay: .15s; margin-left: 24px; }
    .denim-tag:nth-child(3) { animation-delay: .30s; }
    @keyframes slideInTag {
      from { transform: translateX(60px); opacity: 0; }
      to   { transform: translateX(0);    opacity: 1; }
    }
    .dtag-icon {
      width: 32px; height: 32px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 14px;
    }
    .dtag-icon.blue   { background: rgba(26,86,219,.3); color: #60a5fa; }
    .dtag-icon.green  { background: rgba(16,185,129,.3); color: #34d399; }
    .dtag-icon.yellow { background: rgba(245,158,11,.3); color: #fbbf24; }
    .dtag-text { color: rgba(255,255,255,.7); font-size: 12px; font-weight: 600; }
    .dtag-val  { color: #fff; font-weight: 800; font-size: 14px; font-family: var(--font-en); }

    /* ═══ RIGHT PANEL (Form) ═══ */
    .form-panel {
      width: 500px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 48px;
      background: rgba(255,255,255,.03);
      backdrop-filter: blur(24px);
      border-left: 1px solid rgba(255,255,255,.07);
      overflow-y: auto;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      animation: cardEntrance .5s ease both;
    }
    @keyframes cardEntrance {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .login-header {
      text-align: center;
      margin-bottom: 24px;
    }
    .login-title {
      font-size: 28px;
      font-weight: 800;
      color: #fff;
      margin-bottom: 6px;
      font-family: var(--font-bn);
    }
    .login-subtitle {
      font-size: 14px;
      color: rgba(255,255,255,.45);
    }

    /* Avatar ring */
    .avatar-ring {
      width: 72px; height: 72px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), #60a5fa);
      display: flex; align-items: center; justify-content: center;
      font-size: 28px;
      color: #fff;
      margin: 0 auto 16px;
      box-shadow: 0 0 0 6px rgba(26,86,219,.15), 0 0 0 12px rgba(26,86,219,.06);
      animation: pulse-ring 2.5s ease infinite;
    }
    @keyframes pulse-ring {
      0%, 100% { box-shadow: 0 0 0 6px rgba(26,86,219,.15), 0 0 0 12px rgba(26,86,219,.06); }
      50%       { box-shadow: 0 0 0 10px rgba(26,86,219,.2), 0 0 0 20px rgba(26,86,219,.08); }
    }

    /* Auth Tab Switcher */
    .auth-tabs {
      display: flex;
      gap: 6px;
      background: rgba(255,255,255,.05);
      padding: 5px;
      border-radius: var(--radius-sm);
      margin-bottom: 24px;
      border: 1px solid rgba(255,255,255,.08);
    }
    .auth-tab-btn {
      flex: 1;
      padding: 10px 14px;
      border: none;
      border-radius: 8px;
      background: transparent;
      color: rgba(255,255,255,.6);
      font-size: 14px;
      font-weight: 700;
      font-family: var(--font-bn);
      cursor: pointer;
      transition: all var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }
    .auth-tab-btn:hover {
      color: #fff;
      background: rgba(255,255,255,.06);
    }
    .auth-tab-btn.active {
      background: var(--primary);
      color: #fff;
      box-shadow: 0 4px 16px rgba(26,86,219,.4);
    }

    /* Alert */
    .login-alert {
      display: none;
      align-items: flex-start;
      gap: 10px;
      background: rgba(239,68,68,.12);
      border: 1px solid rgba(239,68,68,.3);
      border-radius: var(--radius-sm);
      padding: 12px 14px;
      margin-bottom: 20px;
      color: #fca5a5;
      font-size: 13.5px;
      animation: shake .4s ease;
    }
    .login-alert.show { display: flex; }
    @keyframes shake {
      0%,100% { transform: translateX(0); }
      20%,60% { transform: translateX(-6px); }
      40%,80% { transform: translateX(6px); }
    }

    /* Success alert */
    .login-success {
      display: none;
      align-items: center;
      gap: 10px;
      background: rgba(16,185,129,.12);
      border: 1px solid rgba(16,185,129,.3);
      border-radius: var(--radius-sm);
      padding: 12px 14px;
      margin-bottom: 20px;
      color: #6ee7b7;
      font-size: 13.5px;
    }
    .login-success.show { display: flex; }

    /* Form groups */
    .form-group { margin-bottom: 16px; }

    .form-label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: rgba(255,255,255,.7);
      margin-bottom: 6px;
    }

    .input-wrap {
      position: relative;
    }
    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255,255,255,.25);
      font-size: 15px;
      pointer-events: none;
      transition: color var(--transition);
    }
    .input-wrap:focus-within .input-icon { color: var(--primary); }

    .form-input {
      width: 100%;
      padding: 12px 42px 12px 42px;
      background: rgba(255,255,255,.06);
      border: 1.5px solid rgba(255,255,255,.1);
      border-radius: var(--radius-sm);
      color: #fff;
      font-size: 14px;
      font-family: var(--font-bn);
      outline: none;
      transition: border-color var(--transition), background var(--transition), box-shadow var(--transition);
      caret-color: var(--primary);
    }
    .form-input::placeholder { color: rgba(255,255,255,.25); }
    .form-input:focus {
      border-color: var(--primary);
      background: rgba(26,86,219,.08);
      box-shadow: 0 0 0 4px rgba(26,86,219,.15);
    }
    .form-input.error {
      border-color: var(--danger);
      box-shadow: 0 0 0 4px rgba(239,68,68,.12);
    }

    /* Toggle password */
    .toggle-pass {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: rgba(255,255,255,.3);
      cursor: pointer;
      font-size: 15px;
      padding: 2px;
      transition: color var(--transition);
    }
    .toggle-pass:hover { color: rgba(255,255,255,.7); }

    /* Forgot row */
    .forgot-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 22px;
    }
    .remember-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      color: rgba(255,255,255,.55);
      font-size: 13px;
      user-select: none;
    }
    .custom-check {
      width: 16px; height: 16px;
      border-radius: 4px;
      border: 1.5px solid rgba(255,255,255,.2);
      background: transparent;
      appearance: none;
      cursor: pointer;
      transition: all var(--transition);
      position: relative;
      flex-shrink: 0;
    }
    .custom-check:checked {
      background: var(--primary);
      border-color: var(--primary);
    }
    .custom-check:checked::after {
      content: '';
      position: absolute;
      left: 4px; top: 1px;
      width: 5px; height: 9px;
      border: 2px solid #fff;
      border-left: none; border-top: none;
      transform: rotate(45deg);
    }
    .forgot-link {
      color: #60a5fa;
      font-size: 13px;
      text-decoration: none;
      transition: color var(--transition);
    }
    .forgot-link:hover { color: var(--primary); text-decoration: underline; }

    /* Submit button */
    .btn-login {
      width: 100%;
      padding: 13px;
      border: none;
      border-radius: var(--radius-sm);
      background: linear-gradient(135deg, var(--primary), #3b82f6);
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      font-family: var(--font-bn);
      cursor: pointer;
      transition: all var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(26,86,219,.4);
    }
    .btn-login.btn-register {
      background: linear-gradient(135deg, #059669, #10b981);
      box-shadow: 0 8px 24px rgba(16,185,129,.4);
    }
    .btn-login::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,.12), transparent);
      opacity: 0;
      transition: opacity var(--transition);
    }
    .btn-login:hover::after { opacity: 1; }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(26,86,219,.5); }
    .btn-login.btn-register:hover { box-shadow: 0 12px 32px rgba(16,185,129,.5); }
    .btn-login:active { transform: translateY(0); }
    .btn-login:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    /* Spinner */
    .spinner {
      display: none;
      width: 18px; height: 18px;
      border: 2.5px solid rgba(255,255,255,.3);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin .7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* Divider */
    .login-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 22px 0;
      color: rgba(255,255,255,.2);
      font-size: 12px;
    }
    .login-divider::before,
    .login-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(255,255,255,.1);
    }

    /* Quick login */
    .quick-login {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .quick-hint {
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: var(--radius-sm);
      padding: 10px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: pointer;
      transition: all var(--transition);
    }
    .quick-hint:hover {
      background: rgba(26,86,219,.12);
      border-color: rgba(26,86,219,.3);
    }
    .qh-left { display: flex; align-items: center; gap: 10px; }
    .qh-av {
      width: 32px; height: 32px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 14px; font-weight: 700; color: #fff;
    }
    .qh-av.super { background: linear-gradient(135deg, var(--primary), #60a5fa); }
    .qh-av.mgr   { background: linear-gradient(135deg, var(--success), #34d399); }
    .qh-name  { color: rgba(255,255,255,.8); font-size: 13px; font-weight: 600; }
    .qh-role  { color: rgba(255,255,255,.35); font-size: 11px; }
    .qh-fill  { font-size: 12px; color: rgba(255,255,255,.3); display: flex; align-items: center; gap: 4px; }

    /* Footer note */
    .login-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 12px;
      color: rgba(255,255,255,.35);
    }
    .login-footer a { color: #60a5fa; text-decoration: none; margin: 0 4px; }
    .login-footer a:hover { text-decoration: underline; }

    /* ══ RESPONSIVE ══ */
    @media (max-width: 900px) {
      .brand-panel { display: none; }
      .form-panel  { width: 100%; border-left: none; padding: 32px 24px; }
    }
    @media (max-width: 480px) {
      .form-panel { padding: 24px 20px; }
      .login-title { font-size: 24px; }
    }
  </style>
</head>
<body>

<!-- ════════ BACKGROUND ════════ -->
<div class="bg-scene">
  <div class="bg-grid"></div>
  <div class="shape shape-1"></div>
  <div class="shape shape-2"></div>
  <div class="shape shape-3"></div>
</div>

<!-- ════════ LAYOUT ════════ -->
<div class="login-wrapper">

  <!-- LEFT: Brand Panel -->
  <div class="brand-panel">
    <div class="brand-panel-inner">

      <div class="brand-logo-wrap">
        <div class="brand-logo-icon">
          @if(!empty($orgSetup?->org_logo))
            <img src="{{ asset('storage/' . $orgSetup->org_logo) }}" alt="{{ $orgSetup->org_name ?? 'Logo' }}">
          @else
            <i class="fas fa-vest-patches"></i>
          @endif
        </div>
        <div class="brand-logo-text">
          <div class="brand-logo-name">{{ $orgSetup->org_name ?? 'DenimCraft BD' }}</div>
          <div class="brand-logo-sub">Admin Control Panel</div>
        </div>
      </div>

      <h1 class="brand-headline">
        সব কিছু<br>এক জায়গায়<br><span>নিয়ন্ত্রণ করুন</span>
      </h1>

      <p class="brand-desc">
        অর্ডার ট্র্যাক করুন, স্টক ম্যানেজ করুন, Facebook Pixel মনিটর করুন
        এবং বিক্রয় রিপোর্ট দেখুন — সবকিছু একটি শক্তিশালী ড্যাশবোর্ডে।
      </p>

      <div class="brand-stats">
        <div class="bstat">
          <div class="bstat-val">৩২৮+</div>
          <div class="bstat-label">এই মাসের অর্ডার</div>
        </div>
        <div class="bstat">
          <div class="bstat-val">৳৪.৬L</div>
          <div class="bstat-label">মোট রেভিনিউ</div>
        </div>
        <div class="bstat">
          <div class="bstat-val">৯৮%</div>
          <div class="bstat-label">ডেলিভারি সাফল্য</div>
        </div>
      </div>
    </div>

    <!-- Floating denim tags -->
    <div class="denim-preview">
      <div class="denim-tag">
        <div class="dtag-icon blue"><i class="fas fa-shopping-bag"></i></div>
        <div>
          <div class="dtag-text">নতুন অর্ডার</div>
          <div class="dtag-val">+১২ আজ</div>
        </div>
      </div>
      <div class="denim-tag">
        <div class="dtag-icon green"><i class="fas fa-truck"></i></div>
        <div>
          <div class="dtag-text">ডেলিভারি সম্পন্ন</div>
          <div class="dtag-val">৭৮ টি শিপমেন্টে</div>
        </div>
      </div>
      <div class="denim-tag">
        <div class="dtag-icon yellow"><i class="fas fa-bolt"></i></div>
        <div>
          <div class="dtag-text">ফ্ল্যাশ সেল</div>
          <div class="dtag-val">চলছে এখন</div>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT: Form Panel -->
  <div class="form-panel">
    <div class="login-card">

      <!-- Header -->
      <div class="login-header">
        <div class="avatar-ring" id="headerAvatar">
          <i class="fas fa-user-shield" id="avatarIcon"></i>
        </div>
        <div class="login-title" id="pageTitle">স্বাগতম 👋</div>
        <div class="login-subtitle" id="pageSubtitle">আপনার অ্যাডমিন অ্যাকাউন্টে লগইন করুন</div>
      </div>

      <!-- Auth Mode Tabs (Login / Register) -->
      <div class="auth-tabs">
        <button type="button" class="auth-tab-btn {{ ($mode ?? 'login') === 'login' ? 'active' : '' }}" id="tabBtnLogin" onclick="switchTab('login')">
          <i class="fas fa-sign-in-alt"></i>
          <span>লগইন করুন</span>
        </button>
        <button type="button" class="auth-tab-btn {{ ($mode ?? 'login') === 'register' ? 'active' : '' }}" id="tabBtnRegister" onclick="switchTab('register')">
          <i class="fas fa-user-plus"></i>
          <span>নতুন নিবন্ধন</span>
        </button>
      </div>

      <!-- Backend / Client Error Alert -->
      <div class="login-alert {{ isset($errors) && $errors->any() ? 'show' : '' }}" id="errorAlert">
        <i class="fas fa-exclamation-circle" style="margin-top: 2px;"></i>
        <div id="errorMsg">
          @if(isset($errors) && $errors->any())
            @foreach($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          @else
            ইমেইল বা পাসওয়ার্ড সঠিক নয়।
          @endif
        </div>
      </div>

      <!-- Backend / Client Success Alert -->
      <div class="login-success {{ session('success') || session('status') ? 'show' : '' }}" id="successAlert">
        <i class="fas fa-check-circle"></i>
        <span id="successMsg">{{ session('success') ?? session('status') ?? 'সফল হয়েছে!' }}</span>
      </div>

      <!-- ════════ LOGIN FORM ════════ -->
      <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST" onsubmit="submitAuthForm(event, 'login')" style="{{ ($mode ?? 'login') === 'register' ? 'display:none;' : '' }}">
        @csrf

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="loginEmail">
            <i class="fas fa-envelope me-1" style="opacity:.5"></i> ইমেইল অ্যাড্রেস
          </label>
          <div class="input-wrap">
            <i class="fas fa-envelope input-icon"></i>
            <input
              type="email"
              name="email"
              id="loginEmail"
              class="form-input {{ isset($errors) && $errors->has('email') && ($mode ?? 'login') === 'login' ? 'error' : '' }}"
              value="{{ old('email') }}"
              placeholder="admin@denimcraftbd.com"
              autocomplete="email"
              required
              oninput="clearErrors()"
            >
          </div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="loginPassword">
            <i class="fas fa-lock me-1" style="opacity:.5"></i> পাসওয়ার্ড
          </label>
          <div class="input-wrap">
            <i class="fas fa-lock input-icon"></i>
            <input
              type="password"
              name="password"
              id="loginPassword"
              class="form-input {{ isset($errors) && $errors->has('password') && ($mode ?? 'login') === 'login' ? 'error' : '' }}"
              placeholder="আপনার পাসওয়ার্ড দিন"
              autocomplete="current-password"
              required
              oninput="clearErrors()"
            >
            <button type="button" class="toggle-pass" onclick="togglePassword('loginPassword', 'eyeIconLogin')">
              <i class="fas fa-eye" id="eyeIconLogin"></i>
            </button>
          </div>
        </div>

        <!-- Remember + Forgot -->
        <div class="forgot-row">
          <label class="remember-label">
            <input type="checkbox" name="remember" class="custom-check" id="remember" {{ old('remember') ? 'checked' : '' }}>
            মনে রাখুন
          </label>
          <a href="#" class="forgot-link" onclick="showForgot(event)">পাসওয়ার্ড ভুলে গেছেন?</a>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-login" id="loginBtn">
          <span class="spinner" id="loginSpinner"></span>
          <i class="fas fa-sign-in-alt" id="loginBtnIcon"></i>
          <span id="loginBtnText">লগইন করুন</span>
        </button>

        <!-- Divider -->
        <div class="login-divider">ডেমো অ্যাকাউন্ট দিয়ে টেস্ট করুন</div>

        <!-- Quick login hints -->
        <div class="quick-login">
          <div class="quick-hint" onclick="fillCredentials('admin@denimcraftbd.com','admin123')">
            <div class="qh-left">
              <div class="qh-av super">A</div>
              <div>
                <div class="qh-name">Super Admin</div>
                <div class="qh-role">admin@denimcraftbd.com</div>
              </div>
            </div>
            <div class="qh-fill"><i class="fas fa-bolt"></i> দ্রুত ফিলআপ</div>
          </div>
          <div class="quick-hint" onclick="fillCredentials('manager@denimcraftbd.com','manager123')">
            <div class="qh-left">
              <div class="qh-av mgr">M</div>
              <div>
                <div class="qh-name">Order Manager</div>
                <div class="qh-role">manager@denimcraftbd.com</div>
              </div>
            </div>
            <div class="qh-fill"><i class="fas fa-bolt"></i> দ্রুত ফিলআপ</div>
          </div>
        </div>

      </form>

      <!-- ════════ REGISTRATION FORM ════════ -->
      <form id="registerForm" action="{{ route('admin.register.submit') }}" method="POST" onsubmit="submitAuthForm(event, 'register')" style="{{ ($mode ?? 'login') === 'register' ? '' : 'display:none;' }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
          <label class="form-label" for="regName">
            <i class="fas fa-user me-1" style="opacity:.5"></i> আপনার সম্পূর্ণ নাম
          </label>
          <div class="input-wrap">
            <i class="fas fa-user input-icon"></i>
            <input
              type="text"
              name="name"
              id="regName"
              class="form-input {{ isset($errors) && $errors->has('name') ? 'error' : '' }}"
              value="{{ old('name') }}"
              placeholder="যেমন: তানভীর হাসান"
              autocomplete="name"
              required
              oninput="clearErrors()"
            >
          </div>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="regEmail">
            <i class="fas fa-envelope me-1" style="opacity:.5"></i> ইমেইল অ্যাড্রেস
          </label>
          <div class="input-wrap">
            <i class="fas fa-envelope input-icon"></i>
            <input
              type="email"
              name="email"
              id="regEmail"
              class="form-input {{ isset($errors) && $errors->has('email') && ($mode ?? 'login') === 'register' ? 'error' : '' }}"
              value="{{ old('email') }}"
              placeholder="admin@yourdomain.com"
              autocomplete="email"
              required
              oninput="clearErrors()"
            >
          </div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="regPassword">
            <i class="fas fa-lock me-1" style="opacity:.5"></i> নতুন পাসওয়ার্ড
          </label>
          <div class="input-wrap">
            <i class="fas fa-lock input-icon"></i>
            <input
              type="password"
              name="password"
              id="regPassword"
              class="form-input {{ isset($errors) && $errors->has('password') && ($mode ?? 'login') === 'register' ? 'error' : '' }}"
              placeholder="কমপক্ষে ৬ অক্ষর বিশিষ্ট পাসওয়ার্ড"
              autocomplete="new-password"
              required
              oninput="clearErrors()"
            >
            <button type="button" class="toggle-pass" onclick="togglePassword('regPassword', 'eyeIconReg')">
              <i class="fas fa-eye" id="eyeIconReg"></i>
            </button>
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="form-group" style="margin-bottom: 24px;">
          <label class="form-label" for="regPasswordConfirm">
            <i class="fas fa-shield-halved me-1" style="opacity:.5"></i> পাসওয়ার্ড নিশ্চিত করুন
          </label>
          <div class="input-wrap">
            <i class="fas fa-shield-halved input-icon"></i>
            <input
              type="password"
              name="password_confirmation"
              id="regPasswordConfirm"
              class="form-input"
              placeholder="পাসওয়ার্ড পুনরায় লিখুন"
              autocomplete="new-password"
              required
              oninput="clearErrors()"
            >
            <button type="button" class="toggle-pass" onclick="togglePassword('regPasswordConfirm', 'eyeIconRegConfirm')">
              <i class="fas fa-eye" id="eyeIconRegConfirm"></i>
            </button>
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-login btn-register" id="regBtn">
          <span class="spinner" id="regSpinner"></span>
          <i class="fas fa-user-plus" id="regBtnIcon"></i>
          <span id="regBtnText">অ্যাকাউন্ট তৈরি করুন</span>
        </button>

      </form>

      <!-- Footer Note -->
      <div class="login-footer">
        <i class="fas fa-shield-alt me-1"></i>
        SSL সুরক্ষিত সংযোগ &nbsp;·&nbsp;
        <a href="{{ route('home') }}">মেইন ওয়েবসাইট</a> &nbsp;·&nbsp;
        <a href="{{ route('landingpage.jeans') }}" target="_blank">ল্যান্ডিং পেজ</a>
      </div>

    </div>
  </div>

</div>

<!-- Forgot Password Modal overlay -->
<div id="forgotOverlay" style="
  display:none; position:fixed; inset:0; z-index:200;
  background:rgba(0,0,0,.7); backdrop-filter:blur(8px);
  align-items:center; justify-content:center;">
  <div style="
    background:#1e293b; border:1px solid rgba(255,255,255,.1);
    border-radius:16px; padding:36px; width:380px; max-width:90vw;
    animation:cardEntrance .3s ease both;">
    <div style="color:#fff; font-size:18px; font-weight:700; margin-bottom:6px;">
      <i class="fas fa-key me-2" style="color:#60a5fa"></i>পাসওয়ার্ড রিসেট
    </div>
    <div style="color:rgba(255,255,255,.45); font-size:13px; margin-bottom:24px;">
      আপনার ইমেইল দিন। আমরা পাসওয়ার্ড রিসেট নির্দেশনা পাঠাবো।
    </div>
    <div class="input-wrap" style="margin-bottom:16px;">
      <i class="fas fa-envelope input-icon"></i>
      <input type="email" id="forgotEmail" class="form-input" placeholder="আপনার ইমেইল দিন">
    </div>
    <div style="display:flex; gap:10px;">
      <button type="button" onclick="closeForgot()" style="
        flex:1; padding:12px; border:1px solid rgba(255,255,255,.12);
        border-radius:10px; background:transparent; color:rgba(255,255,255,.6);
        font-family:var(--font-bn); cursor:pointer; font-size:14px;">বাতিল</button>
      <button type="button" onclick="sendReset()" style="
        flex:1; padding:12px; border:none; border-radius:10px;
        background:linear-gradient(135deg,#1a56db,#3b82f6); color:#fff;
        font-family:var(--font-bn); cursor:pointer; font-size:14px; font-weight:700;">
        লিংক পাঠান
      </button>
    </div>
  </div>
</div>

<script>
  /* ══════════════════════════════════
     PARTICLES
  ══════════════════════════════════ */
  const scene = document.querySelector('.bg-scene');
  const cols  = ['rgba(26,86,219,.6)', 'rgba(16,185,129,.5)', 'rgba(96,165,250,.5)'];
  for (let i = 0; i < 20; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.cssText = `
      left: ${Math.random()*100}%;
      width: ${Math.random()*4+2}px;
      height: ${Math.random()*4+2}px;
      background: ${cols[Math.floor(Math.random()*cols.length)]};
      animation-duration: ${Math.random()*15+10}s;
      animation-delay: ${Math.random()*-20}s;
    `;
    scene.appendChild(p);
  }

  /* ══════════════════════════════════
     TAB SWITCHER (LOGIN / REGISTER)
  ══════════════════════════════════ */
  function switchTab(mode) {
    clearErrors();
    const loginForm   = document.getElementById('loginForm');
    const regForm     = document.getElementById('registerForm');
    const tabLogin    = document.getElementById('tabBtnLogin');
    const tabReg      = document.getElementById('tabBtnRegister');
    const title       = document.getElementById('pageTitle');
    const subtitle    = document.getElementById('pageSubtitle');
    const avatarIcon  = document.getElementById('avatarIcon');

    if (mode === 'register') {
      loginForm.style.display = 'none';
      regForm.style.display   = 'block';
      tabLogin.classList.remove('active');
      tabReg.classList.add('active');
      title.textContent       = 'নতুন অ্যাকাউন্ট 👋';
      subtitle.textContent    = 'অ্যাডমিন প্যানেলে নিবন্ধন করুন';
      avatarIcon.className    = 'fas fa-user-plus';
      window.history.replaceState(null, '', '{{ route("admin.register") }}');
    } else {
      regForm.style.display   = 'none';
      loginForm.style.display = 'block';
      tabReg.classList.remove('active');
      tabLogin.classList.add('active');
      title.textContent       = 'স্বাগতম 👋';
      subtitle.textContent    = 'আপনার অ্যাডমিন অ্যাকাউন্টে লগইন করুন';
      avatarIcon.className    = 'fas fa-user-shield';
      window.history.replaceState(null, '', '{{ route("admin.login") }}');
    }
  }

  /* ══════════════════════════════════
     DEMO CREDENTIALS QUICK FILL
  ══════════════════════════════════ */
  function fillCredentials(email, pass) {
    switchTab('login');
    document.getElementById('loginEmail').value    = email;
    document.getElementById('loginPassword').value = pass;
    clearErrors();
    document.getElementById('loginEmail').focus();
  }

  /* ══════════════════════════════════
     TOGGLE PASSWORD
  ══════════════════════════════════ */
  function togglePassword(inputId, iconId) {
    const inp  = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    const isText = inp.type === 'text';
    inp.type   = isText ? 'password' : 'text';
    icon.className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
  }

  /* ══════════════════════════════════
     CLEAR ERRORS
  ══════════════════════════════════ */
  function clearErrors() {
    document.getElementById('errorAlert').classList.remove('show');
    document.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));
  }

  /* ══════════════════════════════════
     FORM SUBMIT SPINNER & VALIDATION
  ══════════════════════════════════ */
  function submitAuthForm(e, type) {
    clearErrors();

    if (type === 'login') {
      const email = document.getElementById('loginEmail').value.trim();
      const pass  = document.getElementById('loginPassword').value;

      if (!email || !pass) {
        e.preventDefault();
        showError('অনুগ্রহ করে ইমেইল এবং পাসওয়ার্ড দুটিই পূরণ করুন।');
        if (!email) document.getElementById('loginEmail').classList.add('error');
        if (!pass)  document.getElementById('loginPassword').classList.add('error');
        return;
      }

      const btn     = document.getElementById('loginBtn');
      const spinner = document.getElementById('loginSpinner');
      const icon    = document.getElementById('loginBtnIcon');
      const text    = document.getElementById('loginBtnText');
      btn.disabled  = true;
      spinner.style.display = 'block';
      icon.style.display    = 'none';
      text.textContent      = 'যাচাই করা হচ্ছে...';
    } else {
      const name    = document.getElementById('regName').value.trim();
      const email   = document.getElementById('regEmail').value.trim();
      const pass    = document.getElementById('regPassword').value;
      const passC   = document.getElementById('regPasswordConfirm').value;

      if (!name || !email || !pass || !passC) {
        e.preventDefault();
        showError('অনুগ্রহ করে সবগুলো ঘর পূরণ করুন।');
        return;
      }

      if (pass.length < 6) {
        e.preventDefault();
        showError('পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।');
        document.getElementById('regPassword').classList.add('error');
        return;
      }

      if (pass !== passC) {
        e.preventDefault();
        showError('পাসওয়ার্ড নিশ্চিতকরণ মিলছে না।');
        document.getElementById('regPasswordConfirm').classList.add('error');
        return;
      }

      const btn     = document.getElementById('regBtn');
      const spinner = document.getElementById('regSpinner');
      const icon    = document.getElementById('regBtnIcon');
      const text    = document.getElementById('regBtnText');
      btn.disabled  = true;
      spinner.style.display = 'block';
      icon.style.display    = 'none';
      text.textContent      = 'অ্যাকাউন্ট তৈরি হচ্ছে...';
    }
  }

  function showError(msg) {
    document.getElementById('errorMsg').innerHTML = `<div>${msg}</div>`;
    const alert = document.getElementById('errorAlert');
    alert.classList.remove('show');
    alert.offsetHeight; // reflow
    alert.classList.add('show');
  }

  /* ══════════════════════════════════
     FORGOT PASSWORD
  ══════════════════════════════════ */
  function showForgot(e) {
    e.preventDefault();
    const overlay = document.getElementById('forgotOverlay');
    overlay.style.display = 'flex';
    setTimeout(() => document.getElementById('forgotEmail').focus(), 100);
  }
  function closeForgot() {
    document.getElementById('forgotOverlay').style.display = 'none';
  }
  function sendReset() {
    const email = document.getElementById('forgotEmail').value.trim();
    if (!email) {
      document.getElementById('forgotEmail').style.borderColor = 'var(--danger)';
      return;
    }
    closeForgot();
    const t = document.createElement('div');
    t.style.cssText = `position:fixed;bottom:24px;right:24px;z-index:9999;
      background:#10b981;color:#fff;padding:12px 20px;border-radius:12px;
      font-family:var(--font-bn);font-size:14px;box-shadow:0 8px 24px rgba(16,185,129,.4);
      animation:cardEntrance .3s ease both`;
    t.innerHTML = '<i class="fas fa-check-circle me-2"></i>রিসেট নির্দেশিকা আপনার ইমেইলে পাঠানো হয়েছে!';
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 4000);
  }

  document.getElementById('forgotOverlay').addEventListener('click', (e) => {
    if (e.target === document.getElementById('forgotOverlay')) closeForgot();
  });
</script>
</body>
</html>
