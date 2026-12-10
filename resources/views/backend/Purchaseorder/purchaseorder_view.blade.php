
@extends('backend.layouts.dashboard') 
@section('content')


<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>ใบออเดอร์ : <small>#OR-{{ sprintf("%05d", $item->id) }}</small></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/list_purchaseorder">Purchase Order</a></li>
          <li class="breadcrumb-item active">#OR-{{ sprintf("%05d", $item->id) }}</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>

<section class="content">
  <div class="container-fluid">
    @if($item->status == 0) 
     <div class="alert alert-primary alert-dismissible">  
      <h5><i class="fa-brands fa-shopify"></i> สถานะใบออเดอร์ #OR-{{ sprintf("%05d", $item->id) }}</h5>
      ออเดอร์ใหม่ รอชำระเงิน!
    </div>
    @elseif($item->status == 1)
    <div class="alert alert-warning alert-dismissible">  
      <h5><i class="fa-solid fa-money-check-dollar"></i> สถานะใบออเดอร์ #OR-{{ sprintf("%05d", $item->id) }}</h5>
      รอการตรวจสอบ การชำระเงิน!
    </div> 
    @elseif($item->status == 2)
    <div class="alert alert-primary alert-dismissible">  
      <h5><i class="fa-solid fa-dolly"></i> สถานะใบออเดอร์ #OR-{{ sprintf("%05d", $item->id) }}</h5>
      เตรียมสินค้าเสร็จสิ้น รอคิวจัดส่ง
    </div>
    @elseif($item->status == 3)
    <div class="alert alert-success alert-dismissible">  
      <h5><i class="fa-solid fa-truck-fast"></i> สถานะใบออเดอร์ #OR-{{ sprintf("%05d", $item->id) }}</h5>
      เสร็จสิ้น จัดส่งแล้ว!
    </div>
    @elseif($item->status == 4)
    <div class="alert alert-danger alert-dismissible">  
      <h5><i class="fa-solid fa-trash-can"></i> สถานะใบออเดอร์ #OR-{{ sprintf("%05d", $item->id) }}</h5>
      ยกเลิก หรือหมดอายุ!
    </div> 
    @endif
    <div class="row">
      <div class="col-12">
        <!-- Main content -->
        <div class="invoice p-3 mb-3">
          <!-- title row -->
          <div class="row">
            <div class="col-12">
              <h4>
                Duckriders.co.th.
                <small class="float-right">วันที่: {{ $item->updated_at }} </small>
              </h4>
            </div>
            <!-- /.col -->
          </div>
          <!-- info row -->
          <div class="row invoice-info">
            <div class="col-sm-4 invoice-col">
              From
              <address>
                <strong>Duck Riders development Co.LTD</strong><br>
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
                <strong>{{ $item->first_name." ".$item->last_name }}</strong><br>
                {{ $item->address1 }}<br>
                {{ $item->address2." ".$item->address3}}<br>
                Phone: {{ $item->phone }}<br>
                Email: {{ $item->email }}<br>
                <strong>User ID : {{ sprintf("%05d", $item->user_id) }}</strong>
              </address>
            </div>
            <!-- /.col -->
            <div class="col-sm-4 invoice-col">
              {{-- <b>Invoice #007612</b><br> --}}
              <br>
              <b>Order ID:</b> {{ $item->order_number ?: ('PO-' . sprintf('%05d', $item->id)) }}<br>
              <b>Tracking:</b> {{ $item->tracking_number ?: '-' }}<br>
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
                  <th>เกี่ยวกับ</th>
                  <th>จำนวน</th>                 
                  <th>ราคาต่อหน่วย</th>
                  <th>ราคา</th>
                </tr>
                </thead>
                <tbody>
                @foreach($products as $product)
                <tr>                  
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->model_name }}</td>
                  <td>{{ $product->type }}</td>
                  <td>{{ $product->amount }}</td>                  
                  <td>{{ number_format($product->price, 2) }}</td>
                  <td>{{ number_format($product->price * $product->amount, 2) }}</td>
                </tr>
                
                @endforeach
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
              @if(!empty($item->img_pay_slip))
              <img src="/imgs/pay_slip/{{ $item->img_pay_slip }}" data-toggle="modal" data-target="#image_model_1" 
              alt="slipbank" style="max-height:350px; width:auto">
              @else
              <img src="/imgs/pay_slip/payment_notfound.png" alt="slipbank" style="max-height:350px; width:auto">
              @endif

              <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                สลิปแนบเป็นหลังฐานการโอนเงิน
              </p>
            </div>
            <!-- /.col -->
            <div class="col-6">
              {{-- <p class="lead">Amount Due 2/22/2014</p> --}}

              <div class="table-responsive">
                <table class="table">
                  <tr>
                    <th style="width:50%">ราคารวม:</th>
                    <td>{{ number_format($item->sub_total, 2) }}</td>
                  </tr>
                  <tr>
                    <th>ภาษี (7%)</th>
                    <td>{{ number_format($item->vat, 2) }}</td>
                  </tr>
                  <tr>
                    <th>ค่าส่ง:</th>
                    <td>0.00</td>
                  </tr>
                  <tr>
                    <th>รวมทั้งหมด:</th>
                    <td>{{ number_format($item->total_cost, 2) }}</td>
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
                <input type="hidden" value="{{ $item->id }}" name="id">
                <div class="form-group">
                  <label>เลขที่สั่งซื้อ (PO)</label>
                  <input type="text" class="form-control rounded-0" name="order_number" maxlength="16" value="{{ $item->order_number ?: ('PO-' . sprintf('%05d', $item->id)) }}">
                </div>
                <div class="form-group ">
                  <label for="exampleSelectRounded0">สถานะออเดอร์</label>
                  <select class="custom-select rounded-0" name="status">                    
                    <option value="0" <?php if($item->status == 0) { echo "selected"; } ?>>ออเดอร์ใหม่</option>
                    <option value="1" <?php if($item->status == 1) { echo "selected"; } ?>>ชำระเงินเสร็จสิ้น</option>
                    <option value="2" <?php if($item->status == 2) { echo "selected"; } ?>>เตรียมสินค้าเสร็จสิ้น</option>
                    <option value="3" <?php if($item->status == 3) { echo "selected"; } ?>>เสร็จสิ้น/จัดส่งแล้ว</option>
                    <option value="4" <?php if($item->status == 4) { echo "selected"; } ?>>ยกเลิก/หมดอายุ</option>                    
                  </select>
                </div>
                <div class="form-group">
                  <label>เลขพัสดุ (Tracking Number)</label>
                  <input type="text" class="form-control rounded-0" name="tracking_number" value="{{ $item->tracking_number ?? '' }}" placeholder="ระบุเลขพัสดุ (ถ้ามี)">
                </div>
                <div class="form-group">
                  <label>หมายเหตุถึงลูกค้า (แสดงบน /purchase_history)</label>
                  <textarea class="form-control rounded-0" name="admin_note" rows="2" data-ai-record-type="order" data-ai-record-id="{{ $item->id }}" placeholder="ระบุข้อความแจ้งสถานะเพิ่มเติม...">{{ $item->admin_note ?? '' }}</textarea>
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
<div class="modal fade" id="image_model_1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $item->first_name." ".$item->last_name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              @if(!empty($item->img_pay_slip))              
              <img src="/imgs/pay_slip/{{ $item->img_pay_slip }}" class="product-image" alt="{{ $item->model_name }}">
              @else              
              <img src="/imgs/pay_slip/payment_notfound.png" class="product-image" alt="{{ $item->model_name }}">
              @endif              
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- ./col -->
      </div>
      <div class="modal-footer justify-content-between text-right">        
        <div></div>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

<script>
  
  $( document ).ready(function() {

  });
</script>

@endsection