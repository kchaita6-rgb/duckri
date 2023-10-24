
@extends('backend.layouts.dashboard') 
@section('content')


<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>ใบออเดอร์ : <small>#OR-00123</small></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/list_purchaseorder">Purchase Order</a></li>
          <li class="breadcrumb-item active">#OR-00123</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>

<section class="content">
  <div class="container-fluid">
    {{-- <div class="alert alert-primary alert-dismissible">  
      <h5><i class="fa-brands fa-shopify"></i> สถานะใบออเดอร์ #OR-00123</h5>
      ออเดอร์ใหม่ รอชำระเงิน!
    </div>
    <div class="alert alert-warning alert-dismissible">  
      <h5><i class="fa-solid fa-money-check-dollar"></i> สถานะใบออเดอร์ #OR-00123</h5>
      รอการตรวจสอบ การชำระเงิน!
    </div> --}}
    <div class="alert alert-success alert-dismissible">  
      <h5><i class="fa-solid fa-truck-fast"></i> สถานะใบออเดอร์ #OR-00123</h5>
      เสร็จสิ้น จัดส่งแล้ว!
    </div>
    {{-- <div class="alert alert-danger alert-dismissible">  
      <h5><i class="fa-solid fa-trash-can"></i> สถานะใบออเดอร์ #OR-00123</h5>
      ยกเลิก หรือหมดอายุ!
    </div> --}}
    <div class="row">
      <div class="col-12">
        <!-- Main content -->
        <div class="invoice p-3 mb-3">
          <!-- title row -->
          <div class="row">
            <div class="col-12">
              <h4>
                Duckriders.co.th.
                <small class="float-right">วันที่: 2023-10-08 17:30</small>
              </h4>
            </div>
            <!-- /.col -->
          </div>
          <!-- info row -->
          <div class="row invoice-info">
            <div class="col-sm-4 invoice-col">
              From
              <address>
                <strong>Duck Rider development Co.LTD</strong><br>
                57/2 ม.2 ต.บางแก้ว<br>
                อ.บางพลี จ.สมุทรปราการ 10540<br>
                Phone: (662) 103-4404<br>
                Email: ananchai@duckriders.co.th
              </address>
            </div>
            <!-- /.col -->
            <div class="col-sm-4 invoice-col">
              To
              <address>
                <strong>นางสาวญาณิดา ณัชชนม์</strong><br>
                795 Folsom Ave, Suite 600<br>
                San Francisco, CA 94107<br>
                Phone: (66) 8-539-1037<br>
                Email: yanida@example.com
              </address>
            </div>
            <!-- /.col -->
            <div class="col-sm-4 invoice-col">
              <b>Invoice #007612</b><br>
              <br>
              <b>Order ID:</b> OR-00123<br>
              <b>Payment Due:</b> 2023-10-08<br>
              <b>Account:</b> กสิกรไทย XXX-X-X2664-X
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->

          <!-- Table row -->
          <div class="row">
            <div class="col-12 table-responsive">
              <table class="table table-striped">
                <thead>
                <tr>
                  
                  <th>รายการ</th>
                  <th>Model #</th>
                  <th>รายละเอียด</th>
                  <th>จำนวน</th>                 
                  <th>ราคาต่อหน่วย</th>
                  <th>ราคา</th>
                </tr>
                </thead>
                <tbody>
                <tr>                  
                  <td>High Power Igniter</td>
                  <td>S7200A200-GHR</td>
                  <td>เครื่องมือและอุปกรณ์ในโรงงาน</td>
                  <td>1</td>                  
                  <td>{{ number_format(180, 2) }}</td>
                  <td>{{ number_format(180, 2) }}</td>
                </tr>
                <tr>                  
                  <td>Temperature Sensor Ultra-Compact digital Radiation</td>
                  <td>FTH50K</td>
                  <td>Sensor & Vision</td>
                  <td>3</td>                  
                  <td>{{ number_format(250, 2) }}</td>
                  <td>{{ number_format(250 * 3, 2) }}</td>
                </tr>
                </tbody>
              </table>
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->

          <div class="row">
            <!-- accepted payments column -->
            <div class="col-6">
              <p class="lead">หลักฐานการโอน:</p>
              <img src="/backend/img/tools/slipbank.jpg" alt="slipbank" style="max-height:350px; width:auto">          

              <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                สลิปแนบเป็นหลังฐานการโอนเงิน
              </p>
            </div>
            <!-- /.col -->
            <div class="col-6">
              <p class="lead">Amount Due 2/22/2014</p>

              <div class="table-responsive">
                <table class="table">
                  <tr>
                    <th style="width:50%">ราคารวม:</th>
                    <td>{{ number_format(750 + 180, 2) }}</td>
                  </tr>
                  <tr>
                    <th>ภาษี (7%)</th>
                    <td>{{ number_format(930 * 0.07, 2) }}</td>
                  </tr>
                  <tr>
                    <th>ค่าส่ง:</th>
                    <td>0.00</td>
                  </tr>
                  <tr>
                    <th>รวมทั้งหมด:</th>
                    <td>{{ number_format(930 * 1.07, 2) }}</td>
                  </tr>
                </table>
              </div>
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
          <div class="row">
            <div class="col-6"></div>
            <div class="col-6">
              <form action="/backend/purchaseorder_update" method="post">
                @csrf
                <div class="form-group ">
                  <label for="exampleSelectRounded0">สถานะออเดอร์</label>
                  <select class="custom-select rounded-0">                    
                    <option><i class="fa-solid fa-cart-shopping"></i> ออเดอร์ใหม่</option>
                    <option>ชำระเงินเสร็จสิ้น</option>
                    <option>เตรียมสินค้าเสร็จสิ้น</option>
                    <option selected>เสร็จสิ้น/จัดส่งแล้ว</option>
                    <option>ยกเลิก/หมดอายุ</option>                    
                  </select>
                </div>
                <!-- this row will not appear when printing -->
                <div class="row no-print">
                  <div class="col-12">              
                    <button type="submit" class="btn btn-success float-right">
                      <i class="fa-solid fa-circle-check"></i>
                      บันทึกออเดอร์
                    </button>
                    <a href="/backend/list_purchaseorder" class="btn btn-danger float-right" style="margin-right: 5px;">
                      <i class="fa-regular fa-rectangle-xmark"></i> ยกเลิก
                    </a>
                  </div>
                </div>
              </form>
            </div>
          </div>
          
        </div>
        <!-- /.invoice -->
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</section>
<!-- /.content -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

<script>
  
  $( document ).ready(function() {

  });
</script>

@endsection