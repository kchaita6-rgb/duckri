<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>เข้าสู่ระบบ — DRD Backend II</title>
  <link rel="icon" type="image/png" href="{{ asset('frontend/img/Logo 2-02.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('backend_ii_assets/css/backend_ii.css') }}?v=20261221p">
</head>
<body class="ii-login-body">
  <div class="ii-login-bg" aria-hidden="true">
    <div class="ii-aurora-orb is-green"></div>
    <div class="ii-aurora-orb is-orange"></div>
    <canvas class="ii-dot-grid-canvas" id="iiDotGridCanvas" data-dot-mode="login" aria-hidden="true"></canvas>
  </div>

  <main class="ii-login-stage">
    <div class="ii-login-brand-top">
      <img src="{{ asset('frontend/img/Logo 2-01.png') }}" alt="Duck Riders Development Co., Ltd.">
    </div>

    <div class="ii-login-card-wrap">
      <section class="ii-login-card" aria-labelledby="loginTitle">
        <header class="ii-login-header">
          <div class="ii-login-badge" aria-hidden="true">
            <img src="{{ asset('frontend/img/Logo 2-02.png') }}" alt="">
          </div>
          <div>
            <h1 id="loginTitle">DRD Backend II</h1>
            <p>ระบบบริหารแผนงานแทน Excel ทั้ง 20 ชีต</p>
          </div>
        </header>

        <div id="loginAlert" class="ii-login-alert" role="alert">
          @if(session('error'))
            {{ session('error') }}
          @elseif($errors->any())
            {{ $errors->first() }}
          @endif
        </div>

        <form id="loginForm" method="POST" action="{{ url('/backend_II/login') }}" novalidate>
          @csrf

          <div class="ii-field">
            <label for="loginInput">
              <span>Email หรือ Username</span>
            </label>
            <div class="ii-input-box" id="loginBox">
              <input
                id="loginInput"
                name="login"
                type="text"
                autocomplete="username"
                placeholder="name@duckriders.local"
                value="{{ old('login') }}"
                required
              >
              <div class="ii-input-rail" id="loginRail"><span></span></div>
            </div>
            <div class="ii-field-hint" id="loginHint"></div>
          </div>

          <div class="ii-field">
            <label for="passwordInput">
              <span>รหัสผ่าน</span>
            </label>
            <div class="ii-input-box" id="passwordBox">
              <input
                id="passwordInput"
                name="password"
                type="password"
                autocomplete="current-password"
                placeholder="กรอกรหัสผ่านของคุณ"
                required
              >
              <button type="button" class="ii-eye-btn" id="togglePwd" aria-label="แสดงหรือซ่อนรหัสผ่าน">
                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
              <div class="ii-input-rail" id="passwordRail"><span></span><i class="ii-energy-orb" id="pwdOrb"></i></div>
            </div>
            <div class="ii-field-hint" id="passwordHint"></div>
          </div>

          <button type="submit" id="submitBtn" class="ii-login-submit">
            <span id="submitLabel">เข้าสู่ระบบ</span>
          </button>
        </form>

        <footer class="ii-login-foot">
          <a href="{{ url('/backend-login') }}">สลับไป /backend เดิม</a>
          <a href="{{ url('/') }}">หน้าเว็บไซต์ DRD</a>
        </footer>
      </section>
    </div>
  </main>

  <script>
    (function () {
      const form = document.getElementById('loginForm');
      const loginInput = document.getElementById('loginInput');
      const passwordInput = document.getElementById('passwordInput');
      const loginBox = document.getElementById('loginBox');
      const passwordBox = document.getElementById('passwordBox');
      const loginRail = document.getElementById('loginRail');
      const passwordRail = document.getElementById('passwordRail');
      const loginHint = document.getElementById('loginHint');
      const passwordHint = document.getElementById('passwordHint');
      const togglePwd = document.getElementById('togglePwd');
      const eyeIcon = document.getElementById('eyeIcon');
      const alertBox = document.getElementById('loginAlert');
      const submitBtn = document.getElementById('submitBtn');
      const cardWrap = document.querySelector('.ii-login-card-wrap');
      const stage = document.querySelector('.ii-login-stage');
      const pwdOrb = document.getElementById('pwdOrb');
      const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      let lastPwdValid = false;

      if (alertBox.textContent.trim() !== '') {
        alertBox.classList.add('show');
      }

      function burstOrb() {
        if (!pwdOrb) return;
        pwdOrb.classList.remove('is-burst');
        void pwdOrb.offsetWidth;
        pwdOrb.classList.add('is-burst');
      }

      function shakeCard() {
        if (!cardWrap) return;
        cardWrap.classList.remove('is-error-shake');
        void cardWrap.offsetWidth;
        cardWrap.classList.add('is-error-shake');
      }

      function setRail(railEl, boxEl, hintEl, state, pct, text) {
        const bar = railEl.querySelector('span');
        railEl.className = 'ii-input-rail' + (state ? ' is-' + state : '');
        boxEl.className = 'ii-input-box' + (state === 'error' ? ' is-error' : '');
        bar.style.width = pct + '%';
        hintEl.className = 'ii-field-hint' + (state ? ' is-' + state : '');
        hintEl.textContent = text || '';
      }

      function validateLogin(showEmptyErr) {
        const v = loginInput.value.trim();
        if (!v) {
          if (showEmptyErr) {
            setRail(loginRail, loginBox, loginHint, 'error', 100, 'กรุณากรอก Email หรือ Username');
          } else {
            setRail(loginRail, loginBox, loginHint, '', 0, '');
          }
          return false;
        }
        if (v.includes('@')) {
          const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
          setRail(loginRail, loginBox, loginHint, ok ? 'valid' : 'warn', ok ? 100 : 55, ok ? 'รูปแบบอีเมลถูกต้อง' : 'กำลังตรวจสอบรูปแบบอีเมล...');
          return ok;
        }
        setRail(loginRail, loginBox, loginHint, v.length >= 3 ? 'valid' : 'warn', v.length >= 3 ? 100 : 40, v.length >= 3 ? 'พร้อมเข้าสู่ระบบด้วย Username' : 'กรอกอย่างน้อย 3 ตัวอักษร');
        return v.length >= 2;
      }

      function validatePwd(showEmptyErr) {
        const v = passwordInput.value;
        if (!v) {
          lastPwdValid = false;
          if (showEmptyErr) {
            setRail(passwordRail, passwordBox, passwordHint, 'error', 100, 'กรุณากรอกรหัสผ่าน');
          } else {
            setRail(passwordRail, passwordBox, passwordHint, '', 0, '');
          }
          return false;
        }
        if (v.length < 6) {
          lastPwdValid = false;
          setRail(passwordRail, passwordBox, passwordHint, 'warn', Math.min(48, v.length * 9), 'รหัสผ่านสั้น — ตรวจสอบให้ครบถ้วน');
          return true;
        }
        setRail(passwordRail, passwordBox, passwordHint, 'valid', 100, 'พร้อมตรวจสอบรหัสผ่าน');
        if (!lastPwdValid) {
          burstOrb();
        }
        lastPwdValid = true;
        return true;
      }

      loginInput.addEventListener('input', () => validateLogin(false));
      passwordInput.addEventListener('input', () => validatePwd(false));
      if (loginInput.value.trim()) validateLogin(false);

      togglePwd.addEventListener('click', () => {
        const isPwd = passwordInput.type === 'password';
        passwordInput.type = isPwd ? 'text' : 'password';
        eyeIcon.innerHTML = isPwd
          ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-10-8-10-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
          : '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>';
      });

      function showError(msg) {
        alertBox.textContent = msg;
        alertBox.classList.remove('show');
        void alertBox.offsetWidth;
        alertBox.classList.add('show');
        shakeCard();
      }

      const wait = (ms) => new Promise((r) => setTimeout(r, ms));

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.remove('show');
        const okUser = validateLogin(true);
        const okPwd = validatePwd(true);
        if (!okUser || !okPwd) {
          shakeCard();
          return;
        }

        const startedAt = Date.now();
        submitBtn.disabled = true;
        submitBtn.classList.remove('is-success');
        submitBtn.innerHTML = '<span class="ii-spinner"></span><span>กำลังตรวจสอบสิทธิ์...</span>';

        try {
          const res = await fetch(form.action, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({
              login: loginInput.value.trim(),
              password: passwordInput.value,
            }),
          });
          const data = await res.json().catch(() => ({}));
          const elapsed = Date.now() - startedAt;
          if (elapsed < 680) await wait(680 - elapsed);

          if (!res.ok || !data.ok) {
            if (res.status === 429) {
              showError('พยายามเข้าสู่ระบบบ่อยเกินไป กรุณารอ 1 นาทีแล้วลองใหม่');
            } else {
              showError(data.message || 'Email/Username หรือรหัสผ่านไม่ถูกต้อง');
            }
            setRail(passwordRail, passwordBox, passwordHint, 'error', 100, 'ตรวจสอบรหัสผ่านอีกครั้ง');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<span>เข้าสู่ระบบ</span>';
            return;
          }

          if (cardWrap) cardWrap.classList.add('is-authed');
          burstOrb();
          setRail(loginRail, loginBox, loginHint, 'valid', 100, 'ยืนยันตัวตนสำเร็จ');
          setRail(passwordRail, passwordBox, passwordHint, 'valid', 100, 'กำลังเข้าสู่แดชบอร์ด...');
          submitBtn.classList.add('is-success');
          submitBtn.innerHTML = '<svg class="ii-check-svg" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><span>เข้าสู่ระบบสำเร็จ</span>';

          await wait(680);
          if (stage) stage.classList.add('is-leaving');
          await wait(440);
          window.location.href = data.redirect || '/backend_II/dashboard';
        } catch (err) {
          showError('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้ กรุณาลองใหม่อีกครั้ง');
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span>เข้าสู่ระบบ</span>';
        }
      });
    })();
  </script>
  <script src="{{ asset('backend_ii_assets/js/backend_ii_dots.js') }}?v=20261221q"></script>
</body>
</html>
