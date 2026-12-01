@extends('frontend.layouts.default') 
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>Terms</span></p>
                <h1 class="mb-0 bread">ข้อกำหนดและเงื่อนไขการใช้บริการ</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 bg-white p-4 p-md-5 rounded shadow-sm">
                <h2 class="mb-4 f1_color">ข้อกำหนดและเงื่อนไขการใช้บริการ (Terms & Conditions)</h2>
                <p class="text-muted">ปรับปรุงล่าสุด: 18 ตุลาคม 2026</p>
                <hr>
                
                <h4 class="mt-4 font-weight-bold">1. บทนำและการยอมรับข้อตกลง</h4>
                <p>ยินดีต้อนรับสู่เว็บไซต์ของ บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด ("บริษัท") การเข้าถึงและการใช้งานเว็บไซต์นี้ถือว่าท่านตกลงและยอมรับข้อกำหนดและเงื่อนไขทั้งหมดที่ระบุไว้ในหน้านี้ หากท่านไม่ยอมรับเงื่อนไขเหล่านี้ โปรดยุติการใช้งานเว็บไซต์ทันที</p>

                <h4 class="mt-4 font-weight-bold">2. การสั่งซื้อสินค้าและบริการ</h4>
                <p>การสั่งซื้อสินค้าหรือการขอใบเสนอราคาผ่านเว็บไซต์นี้ ผู้ใช้บริการต้องให้ข้อมูลที่ถูกต้อง ครบถ้วน และเป็นจริง การยืนยันคำสั่งซื้อจะสมบูรณ์เมื่อบริษัทได้ตรวจสอบความถูกต้องและออกเอกสารยืนยันหรือใบแจ้งหนี้ให้แก่ท่าน</p>

                <h4 class="mt-4 font-weight-bold">3. ราคาและการชำระเงิน</h4>
                <p>ราคาสินค้าและบริการที่ระบุบนเว็บไซต์อาจมีการเปลี่ยนแปลงโดยมิต้องแจ้งให้ทราบล่วงหน้า ราคาทั้งหมดแสดงเป็นสกุลเงินบาท (THB) และอาจรวมหรือยังไม่รวมภาษีมูลค่าเพิ่ม (VAT 7%) ตามที่ระบุไว้ในขั้นตอนการสั่งซื้อ</p>

                <h4 class="mt-4 font-weight-bold">4. ทรัพย์สินทางปัญญา</h4>
                <p>เนื้อหา ข้อมูล เครื่องหมายการค้า รูปภาพ การออกแบบ และซอฟต์แวร์ทั้งหมดบนเว็บไซต์นี้เป็นทรัพย์สินทางปัญญาของ บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด หรือผู้ได้รับอนุญาต ห้ามคัดลอก ดัดแปลง หรือเผยแพร่เพื่อการค้าโดยไม่ได้รับความยินยอมเป็นลายลักษณ์อักษร</p>

                <h4 class="mt-4 font-weight-bold">5. การติดต่อเรา</h4>
                <p>หากท่านมีข้อสงสัยเกี่ยวกับข้อกำหนดและเงื่อนไข สามารถติดต่อเราได้ที่:<br>
                <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด</strong><br>
                57/2 หมู่ 2 ตำบลบางแก้ว อำเภอบางพลี จังหวัดสมุทรปราการ 10540<br>
                โทร: 02-103-4404 | อีเมล: center@duckriders.co.th</p>
            </div>
        </div>
    </div>
</section>

@endsection
