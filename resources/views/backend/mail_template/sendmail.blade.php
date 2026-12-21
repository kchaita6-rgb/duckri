{{--
  ไฟล์: resources/views/backend/mail_template/sendmail.blade.php
  หน้าที่: เทมเพลตอีเมล HTML มาตรฐานธีม DuckRiders Industrial Console รองรับทั้งโหมดสว่างและโหมดมืด (รวม Outlook data-ogsb/data-ogsc)
  ใช้งานร่วมกับ: หน้าเขียนอีเมล backend/mail/mailtest.blade.php (POST /backend/sendmail)
  ตัวแปรที่รับเข้ามา: $details (title, subject, body), $subject2
--}}
@php
  $titleText = trim((string) ($details['title'] ?? ''));
  $subjectText = trim((string) ($details['subject'] ?? ($subject2 ?? '')));
  if ($titleText === '') {
      $titleText = $subjectText !== '' ? $subjectText : 'การสื่อสารจาก DuckRiders';
  }
  $bodyText = (string) ($details['body'] ?? '');
  $preheaderText = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', trim($bodyText)), 140);
  $logoSrc = app()->environment('production')
      ? asset('frontend/img/Logo%202-02.png')
      : 'https://www.duckriders.co.th/frontend/img/Logo%202-02.png';
  $sentAt = now()->timezone('Asia/Bangkok')->format('d/m/Y H:i');
@endphp
<!DOCTYPE html>
<html lang="th" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light dark">
  <meta name="supported-color-schemes" content="light dark">
  <title>{{ $titleText }} — DuckRiders</title>
  <style>
    :root {
      color-scheme: light dark;
      supported-color-schemes: light dark;
    }

    html, body {
      margin: 0 !important;
      padding: 0 !important;
      width: 100% !important;
      height: 100% !important;
      background-color: #F4F7F5;
      color: #111C15;
      font-family: 'Noto Sans Thai', 'Plus Jakarta Sans', Tahoma, Arial, 'Helvetica Neue', Helvetica, sans-serif;
      -webkit-text-size-adjust: 100%;
      -ms-text-size-adjust: 100%;
    }

    a {
      color: #005F2E;
    }

    @media only screen and (max-width: 620px) {
      .dr-mail-outer {
        padding: 16px 10px !important;
      }
      .dr-mail-header-td,
      .dr-mail-subbar-td,
      .dr-mail-body-td,
      .dr-mail-footer-td {
        padding-left: 18px !important;
        padding-right: 18px !important;
      }
      .dr-mail-title {
        font-size: 19px !important;
      }
      .dr-subbar-right {
        display: block !important;
        text-align: left !important;
        padding-top: 6px !important;
      }
    }

    @media (prefers-color-scheme: dark) {
      html, body, .dr-mail-canvas, .dr-mail-outer {
        background-color: #0B120E !important;
        color: #E8F0EB !important;
      }
      .dr-mail-card {
        background-color: #131F18 !important;
        border-color: #263B2D !important;
        box-shadow: none !important;
      }
      .dr-mail-header-td {
        background-color: #063B20 !important;
      }
      .dr-mail-logo-box {
        background-color: #18271E !important;
        border: 1px solid #2D4A37 !important;
      }
      .dr-mail-subbar-td {
        background-color: #18271E !important;
        border-bottom-color: #263B2D !important;
      }
      .dr-mail-badge {
        background-color: #131F18 !important;
        border-color: #2D4A37 !important;
        color: #6EE7B7 !important;
      }
      .dr-mail-date {
        color: #98ABA0 !important;
      }
      .dr-mail-body-td {
        background-color: #131F18 !important;
      }
      .dr-mail-title {
        color: #F0F6F2 !important;
      }
      .dr-mail-divider {
        border-top-color: #263B2D !important;
      }
      .dr-mail-text {
        color: #D5E0D9 !important;
      }
      .dr-mail-sig {
        background-color: #18271E !important;
        border-color: #263B2D !important;
        border-left-color: #22C55E !important;
      }
      .dr-mail-sig-lead {
        color: #4ADE80 !important;
      }
      .dr-mail-sig-company {
        color: #F0F6F2 !important;
      }
      .dr-mail-sig-sub,
      .dr-mail-muted {
        color: #98ABA0 !important;
      }
      .dr-mail-footer-td {
        background-color: #0F1913 !important;
        border-top-color: #263B2D !important;
      }
      .dr-mail-link,
      .dr-mail-body-td a,
      .dr-mail-footer-td a {
        color: #4ADE80 !important;
      }
    }

    /* Outlook Web / Mobile Dark Mode Data Attributes */
    [data-ogsb] .dr-mail-canvas,
    [data-ogsb] .dr-mail-outer {
      background-color: #0B120E !important;
    }
    [data-ogsb] .dr-mail-card,
    [data-ogsb] .dr-mail-body-td {
      background-color: #131F18 !important;
      border-color: #263B2D !important;
    }
    [data-ogsb] .dr-mail-header-td {
      background-color: #063B20 !important;
    }
    [data-ogsb] .dr-mail-subbar-td,
    [data-ogsb] .dr-mail-sig {
      background-color: #18271E !important;
      border-color: #263B2D !important;
    }
    [data-ogsb] .dr-mail-footer-td {
      background-color: #0F1913 !important;
      border-top-color: #263B2D !important;
    }
    [data-ogsc] .dr-mail-title,
    [data-ogsc] .dr-mail-sig-company {
      color: #F0F6F2 !important;
    }
    [data-ogsc] .dr-mail-text {
      color: #D5E0D9 !important;
    }
    [data-ogsc] .dr-mail-sig-lead,
    [data-ogsc] .dr-mail-link {
      color: #4ADE80 !important;
    }
    [data-ogsc] .dr-mail-muted,
    [data-ogsc] .dr-mail-date,
    [data-ogsc] .dr-mail-sig-sub {
      color: #98ABA0 !important;
    }
  </style>
</head>
<body class="dr-mail-canvas" style="margin:0;padding:0;background-color:#F4F7F5;color:#111C15;font-family:'Noto Sans Thai','Plus Jakarta Sans',Tahoma,Arial,'Helvetica Neue',Helvetica,sans-serif;">
  {{-- ข้อความ Preheader แบบซ่อนสำหรับแสดงเป็นตัวอย่างใต้หัวข้อในกล่องจดหมาย --}}
  @if($preheaderText !== '')
    <div style="display:none;font-size:1px;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden;mso-hide:all;">
      {{ $preheaderText }}
    </div>
  @endif

  {{-- โครงสร้างตารางอีเมลหลัก: แถบส้มบนสุด, Header โลโก้, Sub-bar สถานะ/เวลา, เนื้อหา, ลายเซ็น และ Footer --}}
  <table role="presentation" class="dr-mail-outer" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F4F7F5;padding:28px 14px;">
    <tr>
      <td align="center" valign="top">
        <table role="presentation" class="dr-mail-card" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;background-color:#FFFFFF;border:1px solid #D9E2DA;border-radius:14px;overflow:hidden;">
          <!-- DRD Top Orange Accent Bar -->
          <tr>
            <td style="height:5px;background-color:#E8611A;font-size:0;line-height:0;">&nbsp;</td>
          </tr>

          <!-- DRD Industrial Console Brand Header -->
          <tr>
            <td class="dr-mail-header-td" style="background-color:#005F2E;padding:22px 28px;color:#FFFFFF;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td width="64" valign="middle" style="padding-right:16px;">
                    <div class="dr-mail-logo-box" style="width:52px;height:52px;background-color:#FFFFFF;border-radius:11px;padding:6px;text-align:center;box-sizing:border-box;">
                      <img src="{{ $logoSrc }}" alt="DRD" width="40" height="40" style="display:block;width:40px;height:40px;object-fit:contain;border:0;margin:0 auto;">
                    </div>
                  </td>
                  <td valign="middle">
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;color:#FDBA74;margin-bottom:3px;">
                      DRD · DuckRiders Industrial Console
                    </div>
                    <div style="font-size:19px;font-weight:800;color:#FFFFFF;line-height:1.25;">
                      Duck Riders Development Co., Ltd.
                    </div>
                    <div style="font-size:12.5px;color:#CFE8D8;margin-top:2px;">
                      Industrial Automation, Machinery &amp; Engineering Solutions
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Sub-bar Status & Timestamp -->
          <tr>
            <td class="dr-mail-subbar-td" style="background-color:#F1F6F3;padding:11px 28px;border-bottom:1px solid #D9E2DA;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td valign="middle">
                    <span class="dr-mail-badge" style="display:inline-block;padding:3px 10px;background-color:#FFFFFF;border:1px solid #BFC9BD;border-radius:999px;font-size:11px;font-weight:700;color:#005F2E;letter-spacing:0.04em;">
                      DRD SERVICE NOTICE
                    </span>
                  </td>
                  <td class="dr-subbar-right dr-mail-date" align="right" valign="middle" style="font-size:12px;color:#5B6B60;">
                    {{ $sentAt }} (ICT)
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Main Email Content -->
          <tr>
            <td class="dr-mail-body-td" style="background-color:#FFFFFF;padding:28px 28px 24px;">
              <!-- Headline -->
              <h1 class="dr-mail-title" style="margin:0 0 16px;padding-left:12px;border-left:4px solid #E8611A;font-size:21px;font-weight:700;line-height:1.35;color:#111C15;">
                {{ $titleText }}
              </h1>

              <div class="dr-mail-divider" style="border-top:1px solid #E5ECE7;margin:0 0 20px;"></div>

              <!-- Message Body -->
              <div class="dr-mail-text" style="font-size:15px;line-height:1.78;color:#2F3F34;word-break:break-word;overflow-wrap:anywhere;">
                {!! nl2br(e($bodyText)) !!}
              </div>

              <!-- DRD Signature Card -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:28px;">
                <tr>
                  <td class="dr-mail-sig" style="background-color:#F8FAF9;border:1px solid #D9E2DA;border-left:4px solid #005F2E;border-radius:8px;padding:16px 18px;">
                    <div class="dr-mail-sig-lead" style="font-size:14px;font-weight:700;color:#005F2E;margin-bottom:4px;">
                      Thank you &amp; Best Regards,
                    </div>
                    <div class="dr-mail-sig-company" style="font-size:14.5px;font-weight:700;color:#111C15;">
                      DuckRiders Services Team
                    </div>
                    <div class="dr-mail-sig-sub" style="font-size:12.5px;color:#5B6B60;margin-top:2px;">
                      Duck Riders Development Co., Ltd.
                    </div>
                    <div style="margin-top:10px;font-size:12.5px;">
                      <a class="dr-mail-link" href="https://www.duckriders.co.th" target="_blank" style="color:#005F2E;font-weight:600;text-decoration:none;">www.duckriders.co.th</a>
                      <span class="dr-mail-muted" style="color:#94A399;margin:0 6px;">•</span>
                      <a class="dr-mail-link" href="https://www.duckriders.co.th/contact" target="_blank" style="color:#005F2E;font-weight:600;text-decoration:none;">ติดต่อทีมงาน (Contact Us)</a>
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="dr-mail-footer-td" style="background-color:#F1F4F2;border-top:1px solid #D9E2DA;padding:16px 28px;text-align:center;">
              <div class="dr-mail-muted" style="font-size:12px;line-height:1.6;color:#5B6B60;">
                &copy; {{ date('Y') }} <strong>Duck Riders Development Co., Ltd.</strong> &middot; Industrial Console<br>
                อีเมลฉบับนี้จัดส่งจากระบบแจ้งเตือน <span style="font-weight:600;">noreply@duckriders.co.th</span>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
