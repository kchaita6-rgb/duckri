@extends('frontend.layouts.default')
@section('content')
<style>
  .ms-auto {
    margin-left: auto !important;
  }

  .py-7 {
    padding-top: 6rem !important;
    padding-bottom: 6rem !important;
  }

  .bg-gradient-dark {
    background-image: linear-gradient(195deg, #42424a 0%, #191919 100%);
  }

  .position-relative {
    position: relative !important;
  }
</style>
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs"><span class="mr-2"><a href="/">บริการ</a></span></p>
        <h1 class="mb-0 bread">Service</h1>
      </div>
    </div>
  </div>
</div>
<div class="container p-0">

  <div class="col-md-12 text-center py-5">
    <img class="img-fluid" src="/frontend/img/s1.png" style="width:80%">
    <h1 class="f2_color py-3">AUTOMATION MACHINE</h1>
    <div class="dot-1"><i></i></div>
    <p class="font_7 ">We are professional experts in designing and manufacturing custom automated machinery tailored to
      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,
      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions
      and concerns will be addressed with utmost care and expertise..</p>
    <p class="font_7"> เราเป็นผู้เชี่ยวชาญในการออกแบบและผลิตเครื่องจักรอัตโนมัติที่ปรับให้เข้ากันได้กับความต้องการของลูกค้าในวงการอุตสาหกรรมต่างๆ
      โดยการใช้เทคโนโลยีล้ำสมัย เรามุ่งเพิ่มผลผลิต ลดความเสี่ยงในการผลิต และเพิ่มความมีประสิทธิภาพในการทำงานของลูกค้า
      ท่านสามารถเชื่อถือใจในความเชี่ยวชาญของเรา ทุกคำถามและความประสงค์ของท่านจะได้รับการดูแลอย่างใส่ใจจากทีมงานมืออาชีพของเรา</p>

    <!-- <p class="font_7 ">We are the automatic machines designer and manufacturer supporting many sorts of industries.
      Our systems and machines are used to reduce the number of workplaces accidents and human errors,
      and to increase the number of profitability of your business. To make your businesss growing bigger,
      we are ready for eliminating all your machines problems.</p>
    <p class="font_7"> เราคือผู้ออกแบบและผลิตเครื่องจักรอัตโนมัติตามความต้องการของลูกค้าในวงการอุตสาหกรรมต่างๆ มากมายเพื่อเพิ่มผลผลิต ลดความอัตรายแก้พนักงาน แม่ยำและเที่ยงตรง และยกระดับโรงงานอุตสาหกรรมของท่าน เพียงท่านปรึกษาเรา คำถามและปัญหาของท่านจะหมดไป</p> -->
  </div>

  <div class="col-md-12 text-center py-5 bg_section2">
    <img class="img-fluid" src="/frontend/img/s2.png" style="width:80%">
    <h1 class="f1_color py-3">ELECTRICAL CONTROL & PROGRAMMING</h1>
    <div class="dot-1"><i></i></div>
    <p class="font_7 ">We are professional experts in designing and controlling various machinery systems, making it easy for you. Whether it's PLCs, SERVO MOTORS, MICROCONTROLLERS, COMPUTER CONTROL, HMI, or even hardwired circuits like relays, we excel in every detail.
    </p>
    <p class="font_7">
      Furthermore, we specialize in designing control panels and optimizing equipment placement. We offer consultations for a wide range of control panel designs, covering both electrical and control aspects. Rest assured, we are dedicated to delivering top-notch, state-of-the-art services to ensure your success in every project entrusted to us.
    </p>
    <p class="font_7"> เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด
    </p>
    <p class="font_7"> นอกจากนี้ เรายังมีความเชี่ยวชาญในการออกแบบตู้ควบคุม และการวางตำแหน่งอุปกรณ์ที่เหมาะสม ในการให้คำปรึกษาเกี่ยวกับการออกแบบตู้ควบคุมทุกรูปแบบ ไม่ว่าจะเป็นด้านไฟฟ้าหรือควบคุม ทางเรามีความเชี่ยวชาญที่จะให้คำปรึกษาและบริการที่คุณต้องการ ซึ่งเรามุ่งมั่นที่จะให้บริการที่มีคุณภาพและนวัตกรรมทันสมัยที่สุดเพื่อให้ท่านประสบความสำเร็จในทุกๆ โครงการที่เราได้รับมอบหมาย
    </p>
    <!-- <p class="font_7 ">We provide automatic control systems such as PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI and ROBOT SYSTEM. Not only providing those above,
but we also designer the control boxes including installing services.
We are pleased to be one of your system consultants for any kinds of control system.</p>
    <p class="font_7"> เราสามารถช่วยท่านในเรื่องของการออกแบบการควบคุมเครื่องจักรต่างๆได้อย่างง่ายดายไม่ว่าจะเป็น PLC, SERVO MOtOR, MICROCONTROLLER, COMPUTER CONTROL, HMI ROBOT SYSTEM 
      หรือแม้กระทั้งวงจรแบบ Hard Wire เช่น วงจร รีเลย์ เป็นต้น นอกจากนั้นเรายัง ออกแบบตู้คอนโทรล วางตำแหน่งอุปกรณ์ ให้คำปรึกษาในเรื่องของ การออกแบบตู้คอนโทรบต่างๆ มากมาย เรื่องไฟฟ้าาและคอนโทรลไม่ใช่เรื่องใหญ่สำหรับเรา
    </p> -->
  </div>

  <div class="col-md-12 text-center py-5 ">
    <img class="img-fluid" src="/frontend/img/s3.png" style="width:80%">
    <h1 class="f2_color py-3">ELECTRICAL WIRING</h1>
    <div class="dot-1"><i></i></div>
    <p class="font_7 ">If you already have a design, we can work according to your specifications. Whether it's installing control panel cabinets, control panels, touch screen displays, or even connecting control cabinets to your machinery, we have a professional team and complete equipment ready to serve you with the utmost capability..</p>

    <p class="font_7"> ท่านมีแบบอยู่แล้ว? ไม่ต้องกังวล! เราเป็นมืออาชีพที่พร้อมที่จะทำงานตามแบบของท่านอย่างแม่นยำ ไม่ว่าจะเป็นการติดตั้งหรือเดินสายตู้คอนโทรล, คอนโทรลพาเนล, จอทัชสกรีน, หรือแม้กระทั้งตู้คอนโทรลและเชื่อมต่อเข้าเครื่องจักรของท่าน ทีมงานของเรามีความเชี่ยวชาญและอุปกรณ์ที่ครบครันเพื่อให้บริการท่านอย่างมีความสามารถที่สุด</p>


    <!-- <p class="font_7 ">At this point, if you have the drawings in your hands,
it is easy to let us make them real e.g. Wiring Control, Control Panel, Touch Screen. But not just that, we can professionally install the control boxes and integrate them with your machines.</p>

    <p class="font_7"> หากท่านมีแบบอยู่แล้ว เราสามารถทำงานตามแบบของท่านได้ต่มที่กำหนด ไม่ว่าจะเป็นการ เดินสายตู้คอนโทรล คอนโทรลพาเนล จอทัชสกรีน หรือแม้กระทั้งตู้คอนโทรลและเชื่อมต่อเข้าเครื่องจักรของท่าน เรามีทีมงานทืออาชีพและอุปกรณ์ครบครันไว้บริการอย่างสุดความสามารถ</p>
  -->
  </div>






  <div class="col-md-12 text-center py-5 bg_section2">
    <img class="img-fluid" src="/frontend/img/s4.png" style="width:80%">
    <h1 class="f1_color py-3">MACHINE ASSEMBLY</h1>
    <div class="dot-1"><i></i></div>
    <p class="font_7 ">We are experts in assembling high-precision machinery. If you have a design that needs to be assembled, our highly experienced team is ready to assist you.
      Equipped with comprehensive tools, we can ensure that your project is completed within the specified timeframe. Our factory, trusted and managed by several reputable manufacturers,
      has all the necessary tools and equipment for assembling high-precision machinery. We are committed to delivering the highest quality products tailored to your specifications.
      We have earned the trust of many clients and are dedicated to providing you with the best service. Give us the opportunity to serve you, and you will not be disappointed.
      You can have full confidence in our expertise and trust us to assemble your machinery.</p>
    <p class="font_7"> เราเป็นผู้เชี่ยวชาญในการประกอบเครื่องจักรที่มีความละเอียดสูงและมุ่งเน้นในการให้บริการคุณภาพสูงสุดแก่ลูกค้าของเรา ทีมงานของเรามีประสบการณ์ที่มากมายในการประกอบเครื่องจักรที่มีความซับซ้อนและเราพร้อมที่จะช่วยท่านให้ได้ผลิตภัณฑ์ตามความต้องการของท่าน โรงงานของเรามีเครื่องมือและอุปกรณ์ที่ครบครันที่จำเป็นสำหรับการประกอบเครื่องจักรที่ต้องการความละเอียดสูง และเรามุ่งมั่นที่จะทำให้งานของท่านเสร็จสมบูรณ์ตามระยะเวลาที่ท่านกำหนดไว้อย่างแน่นอน
      เราได้รับความไว้วางใจจากลูกค้าหลายรายและเรามุ่งมั่นที่จะให้บริการที่ดีที่สุดให้กับท่าน ทางเรามีความมุ่งมั่นที่จะผลิตผลิตภัณฑ์ที่ตรงตามความต้องการของท่านและจะไม่ผิดหวังให้ท่านได้รับผลิตภัณฑ์ที่มีคุณภาพสูงจากเรา โปรดให้เรามีโอกาสให้บริการและท่านจะพบว่าเราเป็นคู่ค้าที่สามารถเท่าเทียมใจและน่าไว้วางใจอย่างแน่นอนในการประกอบเครื่องจักรของท่าน</p>


    <!-- <p class="font_7 ">We are also professional in assembling the sophisticated machines-
using cutting edge technology and our highly experiences.
We are punctual, which mean you will always be satisfied receiving your oder on time</p>
    <p class="font_7"> เราสามารถประกอบเครื่องจักรที่มีความละเอียดสูงได้ เพียงท่านมีแบบที่ต้องการที่ให้เราประกอบ เรามีทีมงานประสบการณ์สูง ไว้ให้บริการท่าน ด้วยเครื่องมือที่ครบครัน สามารถทำงานของท่านให้เสร็จตามระยะเวลาที่ท่านกำหนดได้อย่างแน่นอน โรงงานผู้ผลิตหลายรายได้ให้ความไว้วางใจและใช้บริหารเสมอมา โปรดไว้วางใจในบริการของเรา แล้วท่านจะไม่ผิดหวังอย่างแน่นอน</p>
   -->
  </div>

  <div class="row py-5">
    <div class="col-12 text-center py-3">
      <h1 class="f1_color ">OUR PRODUCT</h1>
      <div class="dot-1"><i></i></div>
    </div>

    <div class="col-6 col-md-4  img_center ">
      <div class="text-center">
        <img class=" p-3 img-fluid h200" src="/frontend/img/product/pd1.png">
        <p class="text-center">PIPE END FORMING MACHINE</p>
      </div>
    </div>

    <div class="col-6 col-md-4  img_center ">
      <div class="text-center">
        <img class=" p-3 img-fluid h200" src="/frontend/img/product/pd2.png">
        <p class="text-center">PIPE END FORMING MACHINE</p>
      </div>
      </div>  

      <div class="col-6 col-md-4  img_center ">
        <div class="text-center">
          <img class=" p-3 img-fluid h200" src="/frontend/img/product/pd3.png">
          <p class="text-center">PIPE END FORMING MACHINE</p>
        </div>
      </div>
      


      <div class="col-6 col-md-4   img_center">
        <div class="text-center">
          <img class=" p-3 img-fluid h200" src="/frontend/img/product/pd4.png">
          <p class="text-center">PIPE END FORMING MACHINE</p>
        </div>
      </div>
      <div class="col-6 col-md-4  img_center ">
        <div class="text-center">
          <img class=" p-3 img-fluid h200" src="/frontend/img/product/pd5.png">
          <p class="text-center">PIPE END FORMING MACHINE</p>
        </div>
      </div>
      <div class="col-6 col-md-4 img_center ">
        <div class="text-center">
          <img class=" p-3 img-fluid h200" src="/frontend/img/product/pd6.png">
          <p class="text-center">PIPE END FORMING MACHINE</p>
        </div>
      </div>

    </div>



    <div class="row py-5">
      <div class="col-12 text-center py-3">
        <h1 class="f1_color ">OUR CUSTOMER</h1>
        <div class="dot-1"><i></i></div>
      </div>
      <div class="col-4 col-md-3  img_center">
        <img class=" p-3 img-fluid h100" src="/frontend/img/logo/v1.png">
      </div>
      <div class="col-4 col-md-3 img_center ">
        <img class=" p-1 img-fluid h100" src="/frontend/img/logo/v2.png">
      </div>
      <div class="col-4 col-md-3 img_center ">
        <img class=" p-3 img-fluid h100" src="/frontend/img/logo/v3.jpg">
      </div>
      <div class="col-4 col-md-3 img_center ">
        <img class=" p-4 img-fluid h100" src="/frontend/img/logo/v4.png">
      </div>

      <div class="col-4 col-md-3  img_center">
        <img class=" p-3 img-fluid h100" src="/frontend/img/logo/v5.png">
      </div>
      <div class="col-4 col-md-3 img_center ">
        <img class=" p-1 img-fluid h100" src="/frontend/img/logo/v6.png">
      </div>
      <div class="col-4 col-md-3 img_center ">
        <img class=" p-1 img-fluid h100" src="/frontend/img/logo/v7.png">
      </div>
      <div class="col-4 col-md-3 img_center ">
        <img class=" p-2 img-fluid h100" src="/frontend/img/logo/v8.png">
      </div>

      <div class="col-12 text-center py-3">
      <div class="row justify-content-center text-center">
            <div class="col-md-3">
              <h1 class="text-gradient text-info" id="state1" countto="5234">5,234</h1>
              <h5>Projects</h5>
              <p>The “High Performance” level is led by a certified project manager.</p>
              <p>ระดับ “ประสิทธิภาพสูง” นำโดยผู้จัดการโครงการที่ผ่านการรับรอง</p>


            </div>
            <div class="col-md-3">
              <h1 class="text-gradient text-info"><span id="state2" countto="3400">3,400</span>+</h1>
              <h5>Hours</h5>
              <p>That meets quality standards required by our users</p>
              <p>ที่ตรงตามมาตรฐานคุณภาพที่ผู้ใช้ของเรากำหนด</p>
            </div>
            <div class="col-md-3">
              <h1 class="text-gradient text-info"><span id="state3" countto="24">24</span>/7</h1>
              <h5>Support</h5>
              <p>Actively engage team members that finishes on time</p>
              <p>มีส่วนร่วมกับสมาชิกในทีมที่ทำงานเสร็จตรงเวลา</p>
            </div>
          </div>
      </div>
    </div>
  </div>
</div>
@endsection