-- =====================================================================
-- ประเภทไฟล์: Script ปรับปรุงข้อมูลสินค้า #7 (Arduino Mega +WiFi R3 ATmega2560 + ESP8266 32Mb)
-- วัตถุประสงค์: อัปเดตชื่อรุ่น รายละเอียดทางเทคนิค ตาราง DIP-Switch แหล่งอ้างอิง (TH/EN) และไฟล์รูปภาพใหม่
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

UPDATE `product`
SET
  `name` = 'Arduino Mega +WiFi R3 ATmega2560 + ESP8266 (32Mb)',
  `name_en` = 'Arduino Mega +WiFi R3 ATmega2560 + ESP8266 (32Mb)',
  `model_name` = 'ATmega2560 + ESP8266 R3 (CH340G)',
  `about` = 'บอร์ดพัฒนา IoT รุ่นรวมชิป ATmega2560 (5V, 54 Digital I/O, 16 Analog) และ ESP8266 Wi-Fi (3.3V, Flash 32Mb / 4MB) พร้อมชิปแปลง USB-TTL CH340G และพอร์ต Micro-USB ตั้งค่าโหมดการทำงานผ่าน DIP-Switch บนบอร์ดได้ รองรับ Arduino IDE และ Wi-Fi 802.11 b/g/n',
  `about_en` = 'Hybrid IoT development board combining ATmega2560 (5V, 54 digital I/O, 16 analog) and ESP8266 Wi-Fi SoC (3.3V, 32Mb/4MB flash, 802.11 b/g/n) with onboard CH340G USB-TTL converter, Micro-USB port, and 8-position DIP switch matrix.',
  `description` = '<div class="arduino-specification">
  <h3>Arduino Mega +WiFi R3 ATmega2560 + ESP8266 (32Mb)</h3>
  <p>บอร์ดพัฒนา <strong>IIoT / IoT</strong> แบบ All-in-One ที่รวมไมโครคอนโทรลเลอร์ <strong>ATmega2560</strong> (โครงสร้างแบบ Arduino Mega R3) และชิป Wi-Fi <strong>ESP8266</strong> พร้อมหน่วยความจำแฟลช <strong>32Mb (4MB)</strong> และชิปแปลงสัญญาณ USB-TTL <strong>CH340G</strong> ไว้บนบอร์ดเดียวกัน สามารถตั้งค่าให้ทั้งสองชิปทำงานร่วมกันหรือทำงานแยกอิสระได้ผ่านสวิตช์ DIP (DIP-Switch) บนบอร์ด</p>

  <h5 class="mt-3">จุดเด่นและการใช้งาน</h5>
  <ul>
    <li>รวมความสามารถด้านขา I/O จำนวนมากของ <strong>ATmega2560</strong> (Digital 54 ขา, Analog 16 ขา, PWM 15 ขา, Hardware Serial 4 พอร์ต) เข้ากับการเชื่อมต่อไร้สายของ <strong>ESP8266 Wi-Fi 802.11 b/g/n</strong></li>
    <li>หน่วยความจำแฟลชสำหรับ ESP8266 ขนาด <strong>32Mb (4MB)</strong> รองรับเฟิร์มแวร์ AT Command, NodeMCU หรือโปรแกรม Arduino Sketch</li>
    <li>ชิปแปลงสัญญาณ <strong>CH340G</strong> เชื่อมต่อคอมพิวเตอร์ผ่านพอร์ต Micro-USB พร้อมสวิตช์สลับโหมด 8 ตำแหน่ง (DIP-Switch) และปุ่ม <code>Mode</code> สำหรับเข้าโหมดแฟลช ESP8266</li>
    <li>ใช้ขนาดบอร์ดและการวางตำแหน่งขาพินมาตรฐาน Arduino Mega R3 สามารถต่อ Shield ของ Mega R3 ได้</li>
    <li>เหมาะสำหรับงาน IIoT, Smart Factory, ระบบมอนิเตอร์เซนเซอร์ไร้สาย, Smart Home และงานต้นแบบอัตโนมัติ</li>
  </ul>

  <h5 class="mt-3">ข้อมูลจำเพาะทางเทคนิค (Technical Specifications)</h5>
  <table class="table table-bordered table-striped mt-2" style="max-width: 720px;">
    <tbody>
      <tr><th style="width: 42%; background-color: #f8f9fa;">ไมโครคอนโทรลเลอร์หลัก</th><td>ATmega2560 (8-bit AVR, 16 MHz, Logic 5V)</td></tr>
      <tr><th style="background-color: #f8f9fa;">หน่วยความจำ ATmega2560</th><td>Flash 256 KB (Bootloader 8 KB), SRAM 8 KB, EEPROM 4 KB</td></tr>
      <tr><th style="background-color: #f8f9fa;">ขา I/O (ATmega2560)</th><td>Digital I/O 54 ขา (PWM 15 ขา), Analog Input 16 ขา, Hardware Serial 4 พอร์ต</td></tr>
      <tr><th style="background-color: #f8f9fa;">กระแสจ่ายต่อขา I/O</th><td>20 mA (DC Current per I/O Pin)</td></tr>
      <tr><th style="background-color: #f8f9fa;">ชิป Wi-Fi</th><td>ESP8266 (32-bit Tensilica, Logic 3.3V)</td></tr>
      <tr><th style="background-color: #f8f9fa;">หน่วยความจำแฟลช ESP8266</th><td>32 Mb (Megabits) = 4 MB (Megabytes)</td></tr>
      <tr><th style="background-color: #f8f9fa;">มาตรฐาน Wi-Fi / โหมด</th><td>802.11 b/g/n (2.4 GHz) — รองรับ Station (STA) / AP / STA+AP</td></tr>
      <tr><th style="background-color: #f8f9fa;">ชิปแปลง USB-TTL</th><td>CH340G (พอร์ต Micro-USB)</td></tr>
      <tr><th style="background-color: #f8f9fa;">แรงดันไฟเลี้ยง (DC Jack)</th><td>ระบุบนบอร์ด DC 7–16V (แนะนำใช้งาน 7–12V / 9V)</td></tr>
      <tr><th style="background-color: #f8f9fa;">ขนาดบอร์ดโดยประมาณ</th><td>101.5 × 53.3 mm (Form Factor มาตรฐาน Mega R3)</td></tr>
    </tbody>
  </table>

  <h5 class="mt-3">ตารางการตั้งค่า DIP-Switch บนบอร์ด</h5>
  <table class="table table-bordered table-striped mt-2" style="max-width: 720px; font-size: 0.92rem;">
    <thead>
      <tr style="background-color: #f8f9fa;">
        <th>โหมดการทำงาน</th>
        <th class="text-center">1</th>
        <th class="text-center">2</th>
        <th class="text-center">3</th>
        <th class="text-center">4</th>
        <th class="text-center">5</th>
        <th class="text-center">6</th>
        <th class="text-center">7</th>
        <th class="text-center">8</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>CH340 ↔ ESP8266 (อัปโหลดโปรแกรม / แฟลช)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">N/U</td></tr>
      <tr><td>CH340 ↔ ESP8266 (สื่อสาร / Serial Monitor)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>CH340 ↔ ATmega2560 (อัปโหลดโปรแกรม / Serial)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>CH340 ↔ Mega2560 และ Serial3 ↔ ESP8266</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>ATmega2560 ↔ ESP8266 (ทำงานร่วมกัน)</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>แยกอิสระทุกโมดูล (All Independent)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
    </tbody>
  </table>
  <p class="text-muted" style="font-size: 0.88rem;"><em>หมายเหตุ: N/U = ไม่ได้ใช้งาน (No Use) — ขณะอัปโหลดเฟิร์มแวร์เข้า ESP8266 ให้กดปุ่ม <code>Mode</code> บนบอร์ด และตรวจสอบการติดตั้งไดรเวอร์ CH340 รวมถึง Board Manager URL <code>http://arduino.esp8266.com/stable/package_esp8266com_index.json</code> ใน Arduino IDE และโปรดตรวจสอบสกรีนด้านหลังบอร์ดแต่ละล็อตอีกครั้ง</em></p>

  <div class="mt-3 p-3 bg-light rounded border">
    <h6 class="font-weight-bold mb-2">แหล่งอ้างอิง (References)</h6>
    <ul class="mb-0" style="font-size: 0.9rem;">
      <li><a href="https://docs.arduino.cc/hardware/mega-2560/" target="_blank" rel="noopener noreferrer">Arduino Documentation — Arduino Mega 2560 Rev3</a></li>
      <li><a href="https://www.espressif.com/en/products/socs/esp8266" target="_blank" rel="noopener noreferrer">Espressif Systems — ESP8266 Wi-Fi SoC Official Product Page</a></li>
      <li><a href="https://www.wch-ic.com/products/CH340.html" target="_blank" rel="noopener noreferrer">WCH — CH340 USB-to-Serial Converter IC</a></li>
      <li><a href="https://electropeak.com/wifi-mega-r3-atmega2560-esp8266-32mb-memory-usb-ttl-ch340g-board" target="_blank" rel="noopener noreferrer">ElectroPeak — WiFi Mega R3 ATmega2560 + ESP8266 (32Mb) CH340G</a></li>
      <li><a href="https://www.arduitronics.com/product/2265/mega-wifi-dev-board-mega2560-esp8266-ch340g-microusb" target="_blank" rel="noopener noreferrer">Arduitronics — Mega+WiFi Dev Board (Mega2560 + ESP8266 + CH340G MicroUSB)</a></li>
    </ul>
  </div>
</div>',
  `description_en` = '<div class="arduino-specification">
  <h3>Arduino Mega +WiFi R3 ATmega2560 + ESP8266 (32Mb)</h3>
  <p>An all-in-one <strong>IIoT / IoT</strong> development board that integrates the <strong>ATmega2560</strong> microcontroller (Arduino Mega R3 form factor), <strong>ESP8266 Wi-Fi SoC</strong> with <strong>32Mb (4MB)</strong> flash memory, and a <strong>CH340G</strong> USB-to-TTL converter on a single PCB. Both MCUs can operate together or independently via the onboard DIP switch matrix.</p>

  <h5 class="mt-3">Key Features &amp; Applications</h5>
  <ul>
    <li>Combines the high I/O count of <strong>ATmega2560</strong> (54 Digital I/O, 16 Analog inputs, 15 PWM, 4 hardware serial ports) with <strong>ESP8266 802.11 b/g/n Wi-Fi</strong></li>
    <li><strong>32Mb (4MB)</strong> onboard flash memory for the ESP8266 (supports AT command firmware, NodeMCU, or custom Arduino sketches)</li>
    <li><strong>CH340G</strong> USB-to-serial chip with Micro-USB connector, 8-position DIP switch matrix, and onboard <code>Mode</code> button for flashing ESP8266</li>
    <li>Standard Arduino Mega R3 footprint and header layout — compatible with Mega R3 shields</li>
    <li>Ideal for IIoT, smart factory monitoring, wireless sensor gateways, smart home, and automation prototyping</li>
  </ul>

  <h5 class="mt-3">Technical Specifications</h5>
  <table class="table table-bordered table-striped mt-2" style="max-width: 720px;">
    <tbody>
      <tr><th style="width: 42%; background-color: #f8f9fa;">Main Microcontroller</th><td>ATmega2560 (8-bit AVR, 16 MHz, 5V logic)</td></tr>
      <tr><th style="background-color: #f8f9fa;">ATmega2560 Memory</th><td>Flash 256 KB (8 KB bootloader), SRAM 8 KB, EEPROM 4 KB</td></tr>
      <tr><th style="background-color: #f8f9fa;">I/O Pins (ATmega2560)</th><td>54 Digital I/O (15 PWM), 16 Analog Inputs, 4 Hardware Serial Ports</td></tr>
      <tr><th style="background-color: #f8f9fa;">DC Current per I/O Pin</th><td>20 mA</td></tr>
      <tr><th style="background-color: #f8f9fa;">Wi-Fi Microcontroller</th><td>ESP8266 (32-bit Tensilica, 3.3V logic)</td></tr>
      <tr><th style="background-color: #f8f9fa;">ESP8266 Flash Memory</th><td>32 Mb (Megabits) = 4 MB (Megabytes)</td></tr>
      <tr><th style="background-color: #f8f9fa;">Wi-Fi Standard / Modes</th><td>802.11 b/g/n (2.4 GHz) — STA / AP / STA+AP</td></tr>
      <tr><th style="background-color: #f8f9fa;">USB-TTL Converter</th><td>CH340G (Micro-USB connector)</td></tr>
      <tr><th style="background-color: #f8f9fa;">Input Voltage (DC Jack)</th><td>Board silkscreen DC 7–16V (recommended 7–12V / 9V)</td></tr>
      <tr><th style="background-color: #f8f9fa;">Approx. Dimensions</th><td>101.5 × 53.3 mm (Standard Mega R3 footprint)</td></tr>
    </tbody>
  </table>

  <h5 class="mt-3">Onboard DIP Switch Configuration Table</h5>
  <table class="table table-bordered table-striped mt-2" style="max-width: 720px; font-size: 0.92rem;">
    <thead>
      <tr style="background-color: #f8f9fa;">
        <th>Connection Mode</th>
        <th class="text-center">1</th>
        <th class="text-center">2</th>
        <th class="text-center">3</th>
        <th class="text-center">4</th>
        <th class="text-center">5</th>
        <th class="text-center">6</th>
        <th class="text-center">7</th>
        <th class="text-center">8</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>CH340 ↔ ESP8266 (Upload Sketch / Flash)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">N/U</td></tr>
      <tr><td>CH340 ↔ ESP8266 (Serial Monitor / Connect)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>CH340 ↔ ATmega2560 (Upload Sketch / Serial)</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>CH340 ↔ Mega2560 &amp; Serial3 ↔ ESP8266</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>ATmega2560 ↔ ESP8266 (Inter-chip)</td><td class="text-center">ON</td><td class="text-center">ON</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
      <tr><td>All modules work independently</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">OFF</td><td class="text-center">N/U</td></tr>
    </tbody>
  </table>
  <p class="text-muted" style="font-size: 0.88rem;"><em>Note: N/U = No Use. Hold/press the onboard <code>Mode</code> button when flashing the ESP8266. Install the CH340 driver and add <code>http://arduino.esp8266.com/stable/package_esp8266com_index.json</code> to Arduino IDE Additional Boards Manager URLs. Verify against the silkscreen printed on your specific PCB batch.</em></p>

  <div class="mt-3 p-3 bg-light rounded border">
    <h6 class="font-weight-bold mb-2">References</h6>
    <ul class="mb-0" style="font-size: 0.9rem;">
      <li><a href="https://docs.arduino.cc/hardware/mega-2560/" target="_blank" rel="noopener noreferrer">Arduino Documentation — Arduino Mega 2560 Rev3</a></li>
      <li><a href="https://www.espressif.com/en/products/socs/esp8266" target="_blank" rel="noopener noreferrer">Espressif Systems — ESP8266 Wi-Fi SoC Official Product Page</a></li>
      <li><a href="https://www.wch-ic.com/products/CH340.html" target="_blank" rel="noopener noreferrer">WCH — CH340 USB-to-Serial Converter IC</a></li>
      <li><a href="https://electropeak.com/wifi-mega-r3-atmega2560-esp8266-32mb-memory-usb-ttl-ch340g-board" target="_blank" rel="noopener noreferrer">ElectroPeak — WiFi Mega R3 ATmega2560 + ESP8266 (32Mb) CH340G</a></li>
      <li><a href="https://www.arduitronics.com/product/2265/mega-wifi-dev-board-mega2560-esp8266-ch340g-microusb" target="_blank" rel="noopener noreferrer">Arduitronics — Mega+WiFi Dev Board (Mega2560 + ESP8266 + CH340G MicroUSB)</a></li>
    </ul>
  </div>
</div>',
  `status` = 1,
  `updated_at` = NOW()
WHERE `id` = 7;

DELETE FROM `product_picture`
WHERE `product_id` = 7 AND `type` = 1;

INSERT INTO `product_picture` (`product_id`, `type`, `name`)
VALUES (7, 1, 'arduino_mega_wifi_r3_atmega2560.jpg');

COMMIT;
