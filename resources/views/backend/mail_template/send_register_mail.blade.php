{{--
  ไฟล์: resources/views/backend/mail_template/send_register_mail.blade.php
  หน้าที่: เทมเพลตอีเมล HTML ส่งลิงก์ยืนยันอีเมลให้ลูกค้าที่สมัครสมาชิกใหม่
  ตัวแปรที่รับเข้ามา: $details['link']
--}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Duck Riders</title>
</head>
<body>
  <div style="font-size:30px">
    <div style="text-align:center">
        <img src="http://www.duckriders.co.th/frontend/img/p12.png" alt="Duckrider Logo">
    </div>
    <div style="font-size:45px;text-align:center;color:black">
        <strong>Verify your email </strong> <br>
        <strong>กรุณายืนยันอีเมลของท่าน </strong>
    </div>
    <div style="text-align:center">
      <a href="{{ $details['link'] }}" target="_blank" >
          <button style="font-size:22px;background-color:orange;color:honeydew;border-radius:6px;height:60px;width:140px">
                  Verify 
          </button>
      </a>
    </div>
    <div style="text-align:center;color:grey">
      <strong>(คลิกเพื่อยืนยัน)</strong>
    </div>

    <div style="text-align:center;color:grey">
        <strong>Verifying your email address will ensure continued</strong> <br>
        <strong>access to your account</strong> <br>
        <strong>กรุณายืนยันอีเมลของท่านเป็<wbr>นการตรวจสอบว่าท่าน</strong> <br>
        <strong>ยังคงสามารถเข้าถึงข้อมูลบัญชี<wbr>ได้อย่างต่อเนื่อง</strong> <br>
    </div>

    <div style="text-align:center;color:grey">
        <strong>If this wasn't yours, please let us know at</strong> <br>
        <strong>กรณีที่ท่านไม่ได้เป็นผู้ทำการ กรุณาติดต่อที่</strong> <br>
    </div>
    <div style="text-align:center">
        <a href="http://www.duckriders.co.th/contact" target="_blank">
          http://www.duckriders.co.th/contact
        </a>
        <div class="yj6qo"></div>
        <div class="adL"></div>
    </div>
  </div>
</body>
</html>