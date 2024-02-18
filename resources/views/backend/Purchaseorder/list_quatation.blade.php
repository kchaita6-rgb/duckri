
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">ขอใบเสนอราคา <small>(Quatation)</small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">Quatation</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        @if("" != session()->get('red_status'))
        
        <div class="callout callout-success text-success">
          <h5><i class="fa-solid fa-circle-check "></i> บันทึก:</h5>
          {!! session()->get('red_status') !!}
        </div>
        @enderror    
        @if("" != session()->get('red_fail'))
        
        <div class="callout callout-danger text-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> บันทึก:</h5>
          {!! session()->get('red_fail') !!}
        </div>
        @enderror  
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการคำรองขอใบสั่งซื้อ</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">    
            <form action="/backend/list_quotation" method="get">
              @csrf      
              <div class="row">                                                   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">สถานะ </label>
                  <select class="custom-select rounded-0" name="status">
                    <option value="-1" <?php if($status == -1) { echo "selected";} ?>>ทั้งหมด</option>
                    <option value="0" <?php if($status == 0) { echo "selected";} ?>>รอดำเนินการ</option>
                    <option value="1" <?php if($status == 1) { echo "selected";} ?>>เสร็จสิ้น</option>
                    <option value="2" <?php if($status == 2) { echo "selected";} ?>>ยกเลิก</option>
                  </select>
                </div>            
              </div>
              <div class="row mb-3">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
              </div>  
            </form>
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>                     
                  <th style="width: 150px">#</th>  
                  <th>ชื่อลูกค้า</th>
                  <th>E-mail</th>     
                  <th>เบอร์โทร</th>
                  <th>solution</th>                                
                  <th style="width: 40px">สถานะ</th>
                  <th>วันที่ขอ</th>
                  <th>อัพเดตสถานะ</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $key=>$item)
                <tr>
                  <td>#{{ $key + 1 }}</td>             
                  <td>{{ $item->name }}</td>
                  <td>{{ $item->email }}</td>
                  <td>{{ $item->phone }}</td>
                  <td class="text-primary">{{ $item->solution_name }}</td>
                                   
                  <td>
                    @if($item->status == 0)
                    <span class="badge bg-warning"> รอดำเนินการ </span>
                    @elseif($item->status == 1)
                    <span class="badge bg-success"> จัดส่งเรียบร้อย </span>
                    @elseif($item->status == 2)
                    <span class="badge bg-danger"> ยกเลิก </span>
                    @endif
                  </td>
                  <td>{{ $item->created_at }}</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        <a class="dropdown-item" href="/backend/view_quatation/{{ $item->id }}"><i class="text-primary fa-brands fa-algolia"></i> ดูลายละเอียด</a>
                        <a class="dropdown-item" href="/backend/update_quotation?id={{ $item->id }}&status=1"><i class="fa-solid fa-circle-check text-success"></i> จัดส่งเรียบร้อย</a>
                        <a class="dropdown-item" href="/backend/update_quotation?id={{ $item->id }}&status=2"><i class="fa-solid fa-circle-xmark text-danger"></i> ยกเลิก</a>
                      </div>
                    </div>
                  </td>
                </tr> 
                @endforeach
              </tbody>
            </table>
          </div>      
        </div>
        <!-- /.card -->      
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    
  </div>
  <!-- /.container-fluid -->
</div>
<!-- /.content -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

@include('backend.layouts._global.js_table')
@include('backend.layouts._global.js_form_and_date')


<script>

  $(function () {
    
    $('#reservation').daterangepicker()

    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');

   
  });
</script>

@endsection