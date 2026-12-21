{{--
  ไฟล์: resources/views/backend/mail/mailtest.blade.php
  หน้าที่: หน้าเขียนและส่งอีเมลติดต่อลูกค้าผ่านระบบ noreply@duckriders.co.th พร้อมตัวอย่างหน้าตาอีเมลแบบเรียลไทม์ (สลับโหมดสว่าง/มืดได้)
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่ส่งฟอร์ม: POST /backend/sendmail
  Template อีเมลที่ใช้จริง: backend.mail_template.sendmail
--}}
@extends('backend.layouts.dashboard')
@section('title', 'ส่งอีเมล (Mail) — DuckRiders Industrial Console')
@section('content')

<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">ตั้งค่าระบบ เนื้อหา และการสื่อสาร — ส่งอีเมล (Mail)</h1>
    <p class="dr-page-sub">ส่งอีเมลแจ้งเตือนหรือติดต่อลูกค้าผ่านระบบ noreply@duckriders.co.th</p>
  </div>
</div>
@include('backend.system._tabs')

<style>
  .dr-mail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    gap: 18px;
    align-items: start;
  }
  @media (max-width: 1120px) {
    .dr-mail-layout {
      grid-template-columns: 1fr;
    }
  }
  .dr-preview-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .dr-theme-switch {
    display: inline-flex;
    background: var(--dr-subtle, #F1F4F2);
    border: 1px solid var(--dr-border, #D9E2DA);
    border-radius: 9px;
    padding: 3px;
    gap: 4px;
  }
  .dr-theme-btn {
    border: 0;
    background: transparent;
    color: var(--dr-ink-sec, #2F3F34);
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .dr-theme-btn.is-active {
    background: var(--dr-emerald, #005F2E);
    color: #FFFFFF;
  }
  .dr-preview-stage {
    background: #F4F7F5;
    border: 1px solid var(--dr-border, #D9E2DA);
    border-radius: 12px;
    padding: 16px;
    transition: background-color 0.2s ease, border-color 0.2s ease;
  }
  .dr-preview-card {
    background: #FFFFFF;
    border: 1px solid #D9E2DA;
    border-radius: 12px;
    overflow: hidden;
    transition: background-color 0.2s ease, border-color 0.2s ease;
  }
  .dr-preview-topbar {
    height: 4px;
    background: #E8611A;
  }
  .dr-preview-header {
    background: #005F2E;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #FFFFFF;
  }
  .dr-preview-logo {
    width: 42px;
    height: 42px;
    border-radius: 9px;
    background: #FFFFFF;
    padding: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .dr-preview-logo img {
    width: 32px;
    height: 32px;
    object-fit: contain;
    display: block;
  }
  .dr-preview-subbar {
    background: #F1F6F3;
    border-bottom: 1px solid #D9E2DA;
    padding: 8px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
  }
  .dr-preview-badge {
    background: #FFFFFF;
    border: 1px solid #BFC9BD;
    color: #005F2E;
    border-radius: 999px;
    padding: 2px 9px;
    font-weight: 700;
    letter-spacing: 0.04em;
  }
  .dr-preview-body {
    padding: 20px;
    background: #FFFFFF;
  }
  .dr-preview-title {
    margin: 0 0 12px;
    padding-left: 10px;
    border-left: 4px solid #E8611A;
    font-size: 17px;
    font-weight: 700;
    color: #111C15;
    line-height: 1.35;
  }
  .dr-preview-divider {
    border-top: 1px solid #E5ECE7;
    margin: 0 0 14px;
  }
  .dr-preview-text {
    font-size: 13.5px;
    line-height: 1.72;
    color: #2F3F34;
    white-space: pre-wrap;
    word-break: break-word;
    min-height: 70px;
  }
  .dr-preview-sig {
    margin-top: 20px;
    background: #F8FAF9;
    border: 1px solid #D9E2DA;
    border-left: 4px solid #005F2E;
    border-radius: 8px;
    padding: 12px 14px;
  }
  .dr-preview-sig-lead {
    font-size: 13px;
    font-weight: 700;
    color: #005F2E;
  }
  .dr-preview-sig-company {
    font-size: 13.5px;
    font-weight: 700;
    color: #111C15;
    margin-top: 2px;
  }
  .dr-preview-sig-sub {
    font-size: 11.5px;
    color: #5B6B60;
  }
  .dr-preview-links {
    margin-top: 7px;
    font-size: 11.5px;
    color: #005F2E;
    font-weight: 600;
  }
  .dr-preview-footer {
    background: #F1F4F2;
    border-top: 1px solid #D9E2DA;
    padding: 12px 20px;
    text-align: center;
    font-size: 11px;
    color: #5B6B60;
    line-height: 1.5;
  }

  /* Preview Dark Mode */
  .dr-preview-stage.is-dark {
    background: #0B120E;
    border-color: #263B2D;
  }
  .dr-preview-stage.is-dark .dr-preview-card,
  .dr-preview-stage.is-dark .dr-preview-body {
    background: #131F18;
    border-color: #263B2D;
  }
  .dr-preview-stage.is-dark .dr-preview-header {
    background: #063B20;
  }
  .dr-preview-stage.is-dark .dr-preview-logo {
    background: #18271E;
    border: 1px solid #2D4A37;
  }
  .dr-preview-stage.is-dark .dr-preview-subbar {
    background: #18271E;
    border-bottom-color: #263B2D;
    color: #98ABA0;
  }
  .dr-preview-stage.is-dark .dr-preview-badge {
    background: #131F18;
    border-color: #2D4A37;
    color: #6EE7B7;
  }
  .dr-preview-stage.is-dark .dr-preview-title,
  .dr-preview-stage.is-dark .dr-preview-sig-company {
    color: #F0F6F2;
  }
  .dr-preview-stage.is-dark .dr-preview-divider {
    border-top-color: #263B2D;
  }
  .dr-preview-stage.is-dark .dr-preview-text {
    color: #D5E0D9;
  }
  .dr-preview-stage.is-dark .dr-preview-sig {
    background: #18271E;
    border-color: #263B2D;
    border-left-color: #22C55E;
  }
  .dr-preview-stage.is-dark .dr-preview-sig-lead,
  .dr-preview-stage.is-dark .dr-preview-links {
    color: #4ADE80;
  }
  .dr-preview-stage.is-dark .dr-preview-sig-sub,
  .dr-preview-stage.is-dark .dr-preview-footer {
    color: #98ABA0;
  }
  .dr-preview-stage.is-dark .dr-preview-footer {
    background: #0F1913;
    border-top-color: #263B2D;
  }
</style>

<div class="content">
  <div class="container-fluid">
    @if(session()->has('red_status') && session()->get('red_status') !== '')
      <div class="alert alert-success">
        <h5><i class="fa-solid fa-circle-check"></i> บันทึก:</h5>
        {!! session()->get('red_status') !!}
      </div>
    @endif

    @if(session()->has('red_fail') && session()->get('red_fail') !== '')
      <div class="alert alert-danger">
        <h5><i class="fa-solid fa-triangle-exclamation"></i> หมายเหตุ:</h5>
        {!! session()->get('red_fail') !!}
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <h5><i class="fa-solid fa-triangle-exclamation"></i> กรุณาตรวจสอบข้อมูล:</h5>
        <ul class="mb-0 pl-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- เลย์เอาต์ 2 คอลัมน์: ซ้าย=ฟอร์มเขียนอีเมล, ขวา=ตัวอย่างอีเมลแบบ Live Preview --}}
    <div class="dr-mail-layout">
      <!-- Left: Compose Mail Form -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">ผู้ส่ง noreply@duckriders.co.th</h3>
        </div>
        <div class="card-body">
          <form action="/backend/sendmail" method="POST">
            @csrf
            <div class="form-group">
              <label for="mailSubjectInput">Subject <span class="text-danger">*</span></label>
              <input type="text" id="mailSubjectInput" class="form-control" value="{{ old('subject') }}" name="subject" placeholder="เรื่อง" maxlength="255" required>
            </div>
            <div class="form-group">
              <label for="mailToInput">ผู้รับ <code>(ใส่ได้ 1 e-mail)</code> <span class="text-danger">*</span></label>
              <input type="email" id="mailToInput" class="form-control" value="{{ old('tomail') }}" name="tomail" placeholder="example@gmail.com" maxlength="255" required>
            </div>
            <div class="form-group">
              <label for="mailTitleInput">หัวเรื่อง <code>Header</code> <small class="text-muted">(หากเว้นว่างจะใช้ Subject อัตโนมัติ)</small></label>
              <input type="text" id="mailTitleInput" class="form-control" value="{{ old('title') }}" name="title" placeholder="Hi Customer" maxlength="255">
            </div>
            <div class="form-group">
              <label for="mailBodyInput">Body <span class="text-danger">*</span></label>
              <textarea id="mailBodyInput" name="body" class="form-control" rows="9" placeholder="กรอกข้อความที่ต้องการส่งถึงลูกค้า..." maxlength="20000" required>{{ old('body') }}</textarea>
            </div>

            <div class="d-flex align-items-center justify-content-between pt-2">
              <small class="text-muted">รองรับการเว้นวรรคและขึ้นบรรทัดใหม่อัตโนมัติ</small>
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane mr-1"></i> ส่งอีเมล
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Right: DRD Customer Email Template Live Preview -->
      <div class="card">
        <div class="card-header dr-preview-toolbar">
          <h3 class="card-title mb-0">ตัวอย่างหน้าอีเมลที่ลูกค้าได้รับ (DRD UI)</h3>
          <div class="dr-theme-switch" role="group" aria-label="Email Theme Preview">
            <button type="button" class="dr-theme-btn is-active" data-preview-theme="light">☀️ โหมดสว่าง</button>
            <button type="button" class="dr-theme-btn" data-preview-theme="dark">🌙 โหมดมืด</button>
          </div>
        </div>
        <div class="card-body">
          <div id="drMailPreviewStage" class="dr-preview-stage">
            <div class="dr-preview-card">
              <div class="dr-preview-topbar"></div>
              <div class="dr-preview-header">
                <div class="dr-preview-logo">
                  <img src="{{ asset('frontend/img/Logo%202-02.png') }}" alt="DRD">
                </div>
                <div>
                  <div style="font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#FDBA74;">
                    DRD &middot; DuckRiders Industrial Console
                  </div>
                  <div style="font-size:15px;font-weight:800;line-height:1.25;">
                    Duck Riders Development Co., Ltd.
                  </div>
                  <div style="font-size:11px;color:#CFE8D8;">
                    Industrial Automation, Machinery &amp; Engineering Solutions
                  </div>
                </div>
              </div>
              <div class="dr-preview-subbar">
                <span class="dr-preview-badge">DRD SERVICE NOTICE</span>
                <span>{{ now()->timezone('Asia/Bangkok')->format('d/m/Y H:i') }} (ICT)</span>
              </div>
              <div class="dr-preview-body">
                <h4 id="drPreviewTitle" class="dr-preview-title">Hi Customer</h4>
                <div class="dr-preview-divider"></div>
                <div id="drPreviewBody" class="dr-preview-text">ข้อความที่คุณพิมพ์ในช่อง Body จะแสดงที่นี่...</div>

                <div class="dr-preview-sig">
                  <div class="dr-preview-sig-lead">Thank you &amp; Best Regards,</div>
                  <div class="dr-preview-sig-company">DuckRiders Services Team</div>
                  <div class="dr-preview-sig-sub">Duck Riders Development Co., Ltd.</div>
                  <div class="dr-preview-links">www.duckriders.co.th &bull; ติดต่อทีมงาน (Contact Us)</div>
                </div>
              </div>
              <div class="dr-preview-footer">
                &copy; {{ date('Y') }} <strong>Duck Riders Development Co., Ltd.</strong> &middot; Industrial Console<br>
                อีเมลฉบับนี้จัดส่งจากระบบแจ้งเตือน noreply@duckriders.co.th
              </div>
            </div>
          </div>
          <small class="d-block text-muted mt-2">
            * อีเมลจริงจะปรับสีอัตโนมัติตามธีมสว่าง/มืด (<code>prefers-color-scheme</code>) ที่ลูกค้าตั้งค่าไว้บนอุปกรณ์
          </small>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- สคริปต์ซิงก์ข้อความจากฟอร์มไปยังตัวอย่างอีเมลแบบเรียลไทม์ และสลับธีมสว่าง/มืด (ตาม prefers-color-scheme ของผู้ใช้เป็นค่าเริ่มต้น) --}}
<script>
  (function () {
    var subjectEl = document.getElementById('mailSubjectInput');
    var titleEl = document.getElementById('mailTitleInput');
    var bodyEl = document.getElementById('mailBodyInput');
    var previewTitle = document.getElementById('drPreviewTitle');
    var previewBody = document.getElementById('drPreviewBody');
    var stage = document.getElementById('drMailPreviewStage');
    var themeBtns = document.querySelectorAll('[data-preview-theme]');

    function syncPreview() {
      var titleVal = titleEl ? titleEl.value.trim() : '';
      var subjectVal = subjectEl ? subjectEl.value.trim() : '';
      var bodyVal = bodyEl ? bodyEl.value : '';

      if (previewTitle) {
        previewTitle.textContent = titleVal || subjectVal || 'Hi Customer';
      }
      if (previewBody) {
        previewBody.textContent = bodyVal.trim() !== ''
          ? bodyVal
          : 'ข้อความที่คุณพิมพ์ในช่อง Body จะแสดงที่นี่...';
      }
    }

    [subjectEl, titleEl, bodyEl].forEach(function (el) {
      if (!el) return;
      el.addEventListener('input', syncPreview);
      el.addEventListener('change', syncPreview);
    });

    themeBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var mode = btn.getAttribute('data-preview-theme');
        themeBtns.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        if (stage) {
          stage.classList.toggle('is-dark', mode === 'dark');
        }
      });
    });

    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      var darkBtn = document.querySelector('[data-preview-theme="dark"]');
      if (darkBtn) darkBtn.click();
    }

    syncPreview();
  })();
</script>

@endsection
