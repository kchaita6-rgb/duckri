{{--
  ไฟล์: resources/views/backend/mail_template/quotation_sent.blade.php
  หน้าที่: เทมเพลตอีเมล HTML แจ้งลูกค้าเมื่อจัดทำและส่งใบเสนอราคา (แนบไฟล์ PDF)
  ตัวแปรที่รับเข้ามา: $details (quote_number, customer_name, company, total_amount, admin_note, is_registered_member)
  หมายเหตุ: หากลูกค้าเป็นสมาชิก ($is_registered_member) จะแสดงปุ่มลิงก์ไปหน้า /purchase_history
--}}
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>{{ $details['quote_number'] ?? 'ใบเสนอราคา' }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Prompt',Tahoma,Arial,sans-serif;color:#1e293b;">
  <div style="max-width:640px;margin:24px auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
    <div style="background:#005f2e;color:#ffffff;padding:22px 28px;">
      <div style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;opacity:0.85;">DuckRiders Industrial Automation</div>
      <h1 style="margin:6px 0 0;font-size:20px;font-weight:700;">ใบเสนอราคา {{ $details['quote_number'] ?? '' }}</h1>
    </div>
    <div style="padding:24px 28px;line-height:1.65;font-size:14px;">
      <p style="margin-top:0;">เรียน คุณ <strong>{{ $details['customer_name'] ?? 'ลูกค้า' }}</strong>@if(!empty($details['company'])) ({{ $details['company'] }})@endif,</p>
      <p>บริษัท ดั๊กไรเดอร์ส จำกัด (DuckRiders) ได้จัดทำใบเสนอราคาเลขที่ <strong>{{ $details['quote_number'] ?? '' }}</strong> เรียบร้อยแล้ว และได้แนบไฟล์ PDF มากับอีเมลฉบับนี้</p>

      <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px 16px;margin:16px 0;">
        <div><strong>เลขที่ใบเสนอราคา:</strong> {{ $details['quote_number'] ?? '-' }}</div>
        @if(!empty($details['total_amount']))
          <div><strong>ยอดรวมสุทธิ:</strong> ฿{{ number_format((float)$details['total_amount'], 2) }}</div>
        @endif
        @if(!empty($details['admin_note']))
          <div style="margin-top:6px;"><strong>หมายเหตุเพิ่มเติม:</strong> {{ $details['admin_note'] }}</div>
        @endif
      </div>

      @if(!empty($details['is_registered_member']))
      <p>ท่านสามารถเข้าสู่ระบบเพื่อดูประวัติและดาวน์โหลดใบเสนอราคานี้ได้ตลอดเวลาที่หน้าโปรไฟล์ของท่าน:</p>
      <p style="margin:18px 0;">
        <a href="{{ url('/purchase_history') }}" style="display:inline-block;background:#0d9444;color:#ffffff;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:600;">เปิดดูใบเสนอราคาในโปรไฟล์</a>
      </p>
      @endif

      <p style="margin-bottom:0;color:#64748b;font-size:12.5px;">หากมีข้อสงสัยหรือต้องการปรับแก้รายการสินค้า สามารถตอบกลับอีเมลนี้หรือติดต่อผ่าน LINE Official (@duckriders) ได้ทันทีครับ</p>
    </div>
  </div>
</body>
</html>
