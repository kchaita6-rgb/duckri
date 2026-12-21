{{--
  ไฟล์: resources/views/backend/mail_template/send_forgetpassword_mail.blade.php
  หน้าที่: เทมเพลตอีเมล HTML ส่งรหัสผ่านใหม่ให้ลูกค้าเมื่อกดลืมรหัสผ่าน
  ตัวแปรที่รับเข้ามา: $details['new_pass']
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
        <strong>Reset your Password </strong> <br>
        <strong>รหัสใหม่ของท่านคือ </strong>
    </div>
    <div style="text-align:center">      
      <span style="font-size:22px;background-color:rgb(7, 32, 77);color:honeydew;border-radius:6px;height:60px;width:140px">{{ $details['new_pass'] }}</span>    
    </div>
    <div style="text-align:center;color:grey">
      <strong>(โปรดเก็บเป็นความลับ)</strong>
    </div>

    <div style="text-align:center;color:grey">
        <strong>Reset your email&Password  will ensure continued</strong> <br>
        <strong>access to your account</strong> <br>
        <strong>กรุณาเปลี่ยนรหัสผ่านทันที หลังจาก login โดยไปที่</strong> <br>
        <strong style="text-align:center;color:rgb(36, 13, 240)">profile->ความปลอดภัย->รหัสความปลอดภัย</strong><br>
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