<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — AssetReq</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      background: #f0f2f5;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
      overflow: hidden;
    }

    /* Decorative background blobs */
    body::before {
      content: '';
      position: absolute;
      top: -180px; left: -180px;
      width: 560px; height: 560px;
      background: radial-gradient(circle, rgba(236,72,153,.14) 0%, transparent 70%);
      pointer-events: none;
    }
    body::after {
      content: '';
      position: absolute;
      bottom: -160px; right: -160px;
      width: 480px; height: 480px;
      background: radial-gradient(circle, rgba(168,85,247,.12) 0%, transparent 70%);
      pointer-events: none;
    }

    .login-box {
      position: relative;
      z-index: 1;
      display: flex;
      width: 100%;
      max-width: 900px;
      background: #fff;
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 24px 70px rgba(0,0,0,.12), 0 6px 20px rgba(0,0,0,.06);
      border: 1px solid #f3e8ff;
    }

    /* ── Left Panel ── */
    .login-left {
      flex: 1;
      background: linear-gradient(145deg, #ec4899 0%, #a855f7 100%);
      padding: 60px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      color: #fff;
      position: relative;
      overflow: hidden;
    }
    /* Decorative circles inside left panel */
    .login-left::before {
      content: '';
      position: absolute;
      top: -80px; right: -80px;
      width: 260px; height: 260px;
      border-radius: 50%;
      background: rgba(255,255,255,.10);
      pointer-events: none;
    }
    .login-left::after {
      content: '';
      position: absolute;
      bottom: -100px; left: -60px;
      width: 300px; height: 300px;
      border-radius: 50%;
      background: rgba(255,255,255,.07);
      pointer-events: none;
    }

    .left-logo {
      width: 72px; height: 72px;
      background: transparent;
      border: none;
      border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 24px;
      position: relative; z-index: 1;
      /* drop shadow agar logo tetap kontras di atas gradient */
      filter: drop-shadow(0 4px 16px rgba(0,0,0,.25));
    }
    .left-title  { font-size: 28px; font-weight: 800; margin-bottom: 12px; line-height: 1.25; position: relative; z-index: 1; }
    .left-desc   { font-size: 13.5px; color: rgba(255,255,255,.82); line-height: 1.75; margin-bottom: 34px; position: relative; z-index: 1; }
    .left-features { display: flex; flex-direction: column; gap: 12px; position: relative; z-index: 1; }
    .left-feature {
      display: flex; align-items: center; gap: 12px;
      font-size: 13.5px; font-weight: 500; color: rgba(255,255,255,.92);
    }
    .left-feature-icon {
      width: 36px; height: 36px;
      background: rgba(255,255,255,.18);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 15px; flex-shrink: 0;
      border: 1px solid rgba(255,255,255,.22);
    }

    /* ── Right Panel ── */
    .login-right {
      flex: 1;
      padding: 60px 50px;
      display: flex; flex-direction: column; justify-content: center;
      background: #ffffff;
    }
    .right-eyebrow {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 5px 14px;
      background: #fdf2f8;
      border: 1px solid #fbcfe8;
      border-radius: 99px;
      font-size: 11.5px; font-weight: 700;
      color: #db2777;
      margin-bottom: 20px;
      width: fit-content;
    }
    .right-title { font-size: 26px; font-weight: 800; color: #111827; margin-bottom: 6px; letter-spacing: -.3px; }
    .right-sub   { font-size: 13.5px; color: #6b7280; margin-bottom: 34px; }

    .form-group  { margin-bottom: 20px; }
    .form-label  { display: block; font-size: 13px; font-weight: 700; color: #111827; margin-bottom: 7px; }

    .input-wrap  { position: relative; }
    .input-icon  {
      position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
      color: #ec4899; font-size: 14px; pointer-events: none;
    }
    .form-input {
      width: 100%;
      padding: 12px 14px 12px 44px;
      border: 1.5px solid #e5e7eb;
      border-radius: 11px;
      font-size: 14px;
      font-family: inherit;
      color: #111827;
      background: #fff;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .form-input:focus {
      border-color: #ec4899;
      box-shadow: 0 0 0 3.5px rgba(236,72,153,.12);
    }
    .form-input.is-invalid { border-color: #ef4444; }
    .invalid-feedback {
      color: #ef4444; font-size: 12px; margin-top: 5px;
      display: flex; align-items: center; gap: 4px;
    }

    .btn-login {
      width: 100%;
      padding: 13px;
      background: linear-gradient(135deg, #ec4899 0%, #a855f7 100%);
      color: #fff;
      border: none;
      border-radius: 11px;
      font-size: 15px; font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      transition: opacity .2s, box-shadow .2s, transform .15s;
      box-shadow: 0 6px 22px rgba(236,72,153,.32);
      display: flex; align-items: center; justify-content: center; gap: 9px;
      margin-top: 8px;
    }
    .btn-login:hover {
      opacity: .92;
      box-shadow: 0 8px 30px rgba(236,72,153,.42);
      transform: translateY(-1px);
    }
    .btn-login:active { transform: translateY(0); }

    .error-box {
      background: #fdf2f8;
      border: 1px solid #fbcfe8;
      border-radius: 10px;
      padding: 12px 16px;
      margin-bottom: 22px;
      font-size: 13.5px;
      color: #9d174d;
      display: flex; align-items: center; gap: 9px;
    }
    .error-box i { color: #ec4899; }

    .divider {
      display: flex; align-items: center; gap: 12px;
      margin: 22px 0 0;
      color: #9ca3af; font-size: 12px;
    }
    .divider::before, .divider::after {
      content: ''; flex: 1; height: 1px; background: #f3f4f6;
    }

    .login-footer {
      text-align: center; margin-top: 20px;
      font-size: 12px; color: #9ca3af;
    }
    .login-footer strong { color: #ec4899; }

    .pwd-toggle {
      position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
      background: none; border: none;
      color: #9ca3af; cursor: pointer; font-size: 14px;
    }
    .pwd-toggle:hover { color: #ec4899; }

    @media (max-width: 680px) {
      .login-left  { display: none; }
      .login-right { padding: 40px 28px; }
      .login-box   { border-radius: 16px; }
    }
  </style>
</head>
<body>

<div class="login-box">

  <!-- Left Panel -->
  <div class="login-left">
    <div class="left-logo"><img src="{{ asset('images/Logo1.png') }}" alt="ASETRA Logo" style="width:68px;height:68px;object-fit:contain;"></div>
    <div class="left-title">ASETRA</div>
    <div style="font-size:12px;color:rgba(255,255,255,.75);font-weight:400;margin-bottom:22px;line-height:1.5;">
      Asset Submission, Evaluation,<br>Tracking, and Reporting Application
    </div>
    <div class="left-desc">
      Sistem manajemen pengajuan aset yang efisien, transparan,
      dan mudah digunakan oleh seluruh tim.
    </div>
    <div class="left-features">
      <div class="left-feature">
        <div class="left-feature-icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <span>Pengajuan &amp; Persetujuan Aset</span>
      </div>
      <div class="left-feature">
        <div class="left-feature-icon"><i class="fas fa-chart-line"></i></div>
        <span>Analisis ROI &amp; Investasi</span>
      </div>
      <div class="left-feature">
        <div class="left-feature-icon"><i class="fas fa-book"></i></div>
        <span>Jurnal Akuntansi Otomatis</span>
      </div>
      <div class="left-feature">
        <div class="left-feature-icon"><i class="fas fa-users"></i></div>
        <span>Multi-Role: Staff, Finance, Manager</span>
      </div>
    </div>
  </div>

  <!-- Right Panel -->
  <div class="login-right">

    {{-- Logo perusahaan pojok kanan atas --}}
    <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
      <img src="{{ asset('images/Logo2.png') }}" alt="PT Sistem Pengembang Manajemen"
           style="height:44px;width:auto;object-fit:contain;">
    </div>

    <div class="right-eyebrow"><i class="fas fa-boxes"></i> ASETRA</div>
    <div class="right-title">Masuk ke Akun Anda</div>
    <div class="right-sub">Asset Submission, Evaluation, Tracking &amp; Reporting Application</div>

    @if(session('error'))
      <div class="error-box">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
      </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" novalidate>
      @csrf

      <div class="form-group">
        <label class="form-label">Alamat Email</label>
        <div class="input-wrap">
          <i class="fas fa-envelope input-icon"></i>
          <input
            type="email"
            name="email"
            class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
            placeholder="email@perusahaan.com"
            value="{{ old('email') }}"
            required
            autofocus
          >
        </div>
        @error('email')
          <div class="invalid-feedback">
            <i class="fas fa-times-circle"></i> {{ $message }}
          </div>
        @enderror
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input
            type="password"
            name="password"
            id="passwordInput"
            class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
            placeholder="••••••••"
            required
          >
          <button type="button" class="pwd-toggle" onclick="togglePwd()" tabindex="-1">
            <i class="fas fa-eye" id="pwdIcon"></i>
          </button>
        </div>
        @error('password')
          <div class="invalid-feedback">
            <i class="fas fa-times-circle"></i> {{ $message }}
          </div>
        @enderror
      </div>

      <button type="submit" class="btn-login">
        <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
      </button>
    </form>

    <div class="divider">AssetReq</div>

    <div class="login-footer">
      &copy; {{ date('Y') }} ASETRA &mdash; <strong>Asset Submission, Evaluation, Tracking &amp; Reporting Application</strong>
    </div>
  </div>

</div>

<script>
  function togglePwd() {
    var inp = document.getElementById('passwordInput');
    var ico = document.getElementById('pwdIcon');
    if (inp.type === 'password') {
      inp.type = 'text';
      ico.className = 'fas fa-eye-slash';
    } else {
      inp.type = 'password';
      ico.className = 'fas fa-eye';
    }
  }
</script>
</body>
</html>
