{{-- เทมเพลตอีเมลแจ้งเตือนฝ่ายขายเมื่อมีลูกค้าส่งคำขอใบเสนอราคา (RFQ) ผ่านหน้าเว็บไซต์ — แสดงข้อมูลผู้ติดต่อ รายการสินค้า/โซลูชัน และรายละเอียดเพิ่มเติม --}}
@php
  $logoSrc = app()->environment('production')
      ? asset('frontend/img/Logo%202-02.png')
      : 'https://www.duckriders.co.th/frontend/img/Logo%202-02.png';
  $items = $quoteData['items'] ?? [];
  $quoteTypeMap = [
      'product' => 'สินค้า (Product)',
      'solution' => 'โซลูชัน / เครื่องจักร (Solutions)',
      'mixed' => 'สินค้าและโซลูชัน (Product & Solutions)',
  ];
  $quoteTypeLabel = $quoteTypeMap[$quoteData['quote_type'] ?? 'product'] ?? ($quoteData['quote_type'] ?? 'Product');
@endphp
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Request Quote {{ $quoteData['ref'] ?? '' }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f6f4; font-family: Tahoma, Arial, 'Helvetica Neue', Helvetica, sans-serif; color:#1e293b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f6f4; padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px; background-color:#ffffff; border-radius:10px; overflow:hidden; border:1px solid #d1e7dd;">
          <!-- Top Orange Accent Bar -->
          <tr>
            <td style="height:5px; background-color:#ea580c; font-size:0; line-height:0;">&nbsp;</td>
          </tr>

          <!-- Formal Header (Green Theme + Logo) -->
          <tr>
            <td style="background-color:#064e3b; padding:22px 26px; color:#ffffff;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="76" valign="middle" style="padding-right:16px;">
                    <img src="{{ $logoSrc }}" alt="Duck Riders Logo" width="68" style="display:block; width:68px; max-width:68px; height:auto; margin:0 auto; border:0;">
                  </td>
                  <td valign="middle">
                    <div style="font-size:11px; letter-spacing:1.2px; text-transform:uppercase; color:#fdba74; font-weight:bold;">
                      Duck Riders Development Co., Ltd.
                    </div>
                    <h1 style="margin:4px 0 2px; font-size:20px; font-weight:bold; color:#ffffff; line-height:1.3;">
                      ใบแจ้งคำขอใบเสนอราคา (Request for Quotation)
                    </h1>
                    <div style="font-size:13px; color:#a7f3d0;">
                      เอกสารอ้างอิงภายในระบบ: <strong style="color:#ffffff;">{{ $quoteData['ref'] ?? '-' }}</strong>
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Summary Status Strip -->
          <tr>
            <td style="background-color:#f0fdf4; padding:14px 26px; border-bottom:1px solid #d1e7dd;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td valign="middle" style="font-size:13px; color:#065f46;">
                    <strong>เลขที่อ้างอิง:</strong>
                    <span style="display:inline-block; margin-left:6px; padding:3px 10px; background-color:#ffffff; color:#0f766e; border:1px solid #99f6e4; border-radius:999px; font-weight:bold;">
                      {{ $quoteData['ref'] ?? '-' }}
                    </span>
                  </td>
                  <td align="right" valign="middle" style="font-size:13px;">
                    <span style="display:inline-block; padding:3px 12px; background-color:#fff7ed; color:#c2410c; border:1px solid #fed7aa; border-radius:999px; font-weight:bold;">
                      {{ count($items) }} รายการ
                    </span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Main Content -->
          <tr>
            <td style="padding:26px;">
              <p style="margin:0 0 18px; font-size:14px; color:#334155; line-height:1.6;">
                เรียน ฝ่ายขายและทีมงานที่เกี่ยวข้อง,<br>
                มีลูกค้าส่งคำขอใบเสนอราคาผ่านหน้าเว็บไซต์ <strong>Duck Riders</strong> โดยมีรายละเอียดข้อมูลผู้ติดต่อและรายการที่ต้องการดังต่อไปนี้:
              </p>

              <!-- Section 1: Customer Information -->
              <div style="margin:0 0 10px; font-size:14px; font-weight:bold; color:#064e3b; border-left:4px solid #0f766e; padding-left:10px;">
                ข้อมูลผู้ติดต่อสำหรับออกใบเสนอราคา
              </div>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse; margin-bottom:24px; font-size:13.5px;">
                <tr>
                  <td style="padding:9px 12px; background-color:#f0fdf4; border:1px solid #d1e7dd; width:170px; font-weight:bold; color:#065f46;">วันที่ส่งคำขอ</td>
                  <td style="padding:9px 12px; border:1px solid #d1e7dd; color:#0f172a;">{{ $quoteData['submitted_at'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:9px 12px; background-color:#f0fdf4; border:1px solid #d1e7dd; font-weight:bold; color:#065f46;">ชื่อ-นามสกุล / ผู้ติดต่อ</td>
                  <td style="padding:9px 12px; border:1px solid #d1e7dd; color:#0f172a; font-weight:bold;">{{ $quoteData['name'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:9px 12px; background-color:#f0fdf4; border:1px solid #d1e7dd; font-weight:bold; color:#065f46;">บริษัท / หน่วยงาน</td>
                  <td style="padding:9px 12px; border:1px solid #d1e7dd; color:#0f172a;">{{ !empty($quoteData['company']) ? $quoteData['company'] : '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:9px 12px; background-color:#f0fdf4; border:1px solid #d1e7dd; font-weight:bold; color:#065f46;">อีเมลลูกค้า</td>
                  <td style="padding:9px 12px; border:1px solid #d1e7dd; color:#0f766e; font-weight:bold;">{{ $quoteData['email'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:9px 12px; background-color:#f0fdf4; border:1px solid #d1e7dd; font-weight:bold; color:#065f46;">เบอร์โทรศัพท์</td>
                  <td style="padding:9px 12px; border:1px solid #d1e7dd; color:#0f172a;">{{ $quoteData['phone'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:9px 12px; background-color:#f0fdf4; border:1px solid #d1e7dd; font-weight:bold; color:#065f46;">ประเภทคำขอ</td>
                  <td style="padding:9px 12px; border:1px solid #d1e7dd; color:#c2410c; font-weight:bold;">{{ $quoteTypeLabel }}</td>
                </tr>
              </table>

              <!-- Section 2: Requested Items -->
              <div style="margin:0 0 10px; font-size:14px; font-weight:bold; color:#064e3b; border-left:4px solid #ea580c; padding-left:10px;">
                รายการสินค้า / โซลูชันที่ขอใบเสนอราคา
              </div>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse; margin-bottom:24px; font-size:13px;">
                <thead>
                  <tr style="background-color:#0f766e; color:#ffffff;">
                    <th align="center" style="padding:10px 8px; border:1px solid #0f766e; width:42px;">ลำดับ</th>
                    <th align="left" style="padding:10px 10px; border:1px solid #0f766e;">รายการสินค้า / บริการ</th>
                    <th align="left" style="padding:10px 10px; border:1px solid #0f766e;">แบรนด์ / หมวดหมู่</th>
                    <th align="center" style="padding:10px 8px; border:1px solid #0f766e; width:74px;">จำนวน</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($items as $index => $item)
                    <tr style="background-color:{{ $index % 2 === 1 ? '#f8fafc' : '#ffffff' }};">
                      <td align="center" style="padding:9px 8px; border:1px solid #d1e7dd; color:#475569;">{{ $index + 1 }}</td>
                      <td style="padding:9px 10px; border:1px solid #d1e7dd; color:#0f172a;">
                        <strong>{{ $item['name'] ?? '-' }}</strong>
                        <div style="font-size:11.5px; color:#64748b; margin-top:2px;">
                          {{ ($item['item_type'] ?? 'product') === 'solution' ? 'Solutions / เครื่องจักร' : 'Product' }} (ID: {{ $item['id'] ?? '-' }})
                        </div>
                      </td>
                      <td style="padding:9px 10px; border:1px solid #d1e7dd; color:#334155;">
                        {{ !empty($item['brand']) ? $item['brand'] : '-' }}
                        @if(!empty($item['type']))
                          <div style="font-size:11.5px; color:#64748b; margin-top:2px;">{{ $item['type'] }}</div>
                        @endif
                      </td>
                      <td align="center" style="padding:9px 8px; border:1px solid #d1e7dd;">
                        <span style="display:inline-block; min-width:28px; padding:2px 8px; background-color:#fff7ed; color:#c2410c; border:1px solid #fed7aa; border-radius:4px; font-weight:bold;">
                          {{ $item['amount'] ?? 1 }}
                        </span>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>

              <!-- Section 3: Additional Details -->
              <div style="margin:0 0 10px; font-size:14px; font-weight:bold; color:#064e3b; border-left:4px solid #0f766e; padding-left:10px;">
                รายละเอียดเพิ่มเติม / สเปกที่ต้องการ
              </div>
              <div style="padding:14px 16px; background-color:#fffbf5; border:1px solid #fed7aa; border-left:4px solid #ea580c; border-radius:6px; font-size:13.5px; color:#334155; line-height:1.6; white-space:pre-line;">{{ !empty($quoteData['detail']) ? $quoteData['detail'] : '-' }}</div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding:16px 26px; background-color:#f0fdf4; border-top:2px solid #0f766e; font-size:12px; color:#475569; line-height:1.6;">
              <strong style="color:#064e3b;">Duck Riders Development Co., Ltd.</strong><br>
              อีเมลฉบับนี้ถูกส่งอัตโนมัติจากระบบขอใบเสนอราคาเว็บไซต์ — ท่านสามารถกด <strong>Reply</strong> เพื่อตอบกลับไปยังลูกค้า (<span style="color:#0f766e;">{{ $quoteData['email'] ?? '' }}</span>) ได้โดยตรง
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
