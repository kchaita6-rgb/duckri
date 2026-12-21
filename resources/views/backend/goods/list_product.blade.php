
{{--
  ไฟล์: resources/views/backend/goods/list_product.blade.php
  หน้าที่: หน้ารายการสินค้าในคลัง พร้อมฟอร์มกรอง (ประเภท/หมวดหมู่/แบรนด์/สถานะ) และตาราง DataTable
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.goods._tabs
  Route ที่เกี่ยวข้อง: GET /backend/listproduct, AJAX POST /backend/get_category, /backend/viewproduct/{id}, /backend/editproduct/{id}
  ตัวแปรที่รับเข้ามา: $items, $product_type, $product_category, $product_brand, $product_type_id, $product_category_id, $product_brand_id, $status
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

@include('backend.goods._tabs')

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        @if("" != session()->get('red_status'))
        <div class="alert alert-success alert-dismissable" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> บันทึก</h5>
            <p class="mb-0">{!! session()->get('red_status') !!}</p>
        </div>
        @elseif("" != session()->get('fail_status'))
        <div class="alert alert-warning alert-dismissable" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> ผิดพลาด</h5>
            <p class="mb-0">{!! session()->get('fail_status') !!}</p>
        </div>
        @enderror    
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการสินค้าในคลัง</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            {{-- ฟอร์มกรองสินค้าตามประเภท หมวดหมู่ แบรนด์ และสถานะ --}}
            <form action="/backend/listproduct" method="get">
              @csrf
              <div class="row">
                <div class="form-group col-3">
                  <label for="exampleSelectRounded0">ประเภทสินค้า </label>
                  <select class="custom-select rounded-0" id="product_type_id"
                  name="product_type_id" onchange="type_change(this)">
                    <option value="">ทั้งหมด</option>
                    @foreach($product_type as $key => $item)
                    <option value="{{ $item->id }}" <?php if($item->id == $product_type_id) { echo "selected";} ?>>{{ $item->name }}</option>
                    @endforeach 
                  </select>
                </div>
                <div class="form-group col-3">
                  <label for="exampleSelectRounded0">หมวดหมู่ </label>
                  <select class="custom-select rounded-0" id="product_category_id" 
                  name="product_category_id">  
                    <option value="">ทั้งหมด</option>                
                    @foreach($product_category as $key => $item)
                    <option value="{{ $item->id }}" <?php if($item->id == $product_category_id) { echo "selected";} ?>>{{ $item->name }}</option>
                    @endforeach 
                  </select>
                </div>
                <div class="form-group col-3">
                  <label for="exampleSelectRounded0">Brand </label>
                  <select class="custom-select rounded-0" name="product_brand_id">
                    <option value="">ทั้งหมด</option>
                    @foreach($product_brand as $key => $item)
                    <option value="{{ $item->id }}" <?php if($item->id == $product_brand_id) { echo "selected";} ?>>{{ $item->name }}</option>
                    @endforeach	
                  </select>
                </div>
                <div class="form-group col-2">
                  <label for="exampleSelectRounded0">สถานะ </label>
                  <select class="custom-select rounded-0" name="status">                    
                    <option value="2">ทั้งหมด</option>                
                    <option value="1" <?php if(1 == $status) { echo "selected";} ?>>มีสินค้า</option>
                    <option value="0" <?php if(0 == $status) { echo "selected";} ?>>สินค้าหมด</option>
                    
                  </select>
                </div>
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i>ค้นหา
              </button>
              <hr>
            </form>

            {{-- ตารางรายการสินค้าทั้งหมด (DataTable #tablejs_link พร้อมปุ่ม copy, excel, print, colvis) --}}
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>                  
                  <th>Name</th>
                  <th>Model No.</th>
                  <th>Brands</th>
                  <th>ประเภท</th>
                  <th>ราคา</th>
                  <th style="width: 40px">Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $item)
                <tr>
                  <td>{{ $item->id }}</td>
                  <td>{{ $item->name }}</td>
                  <td>{{ $item->model_name }}</td>
                  <td>{{ $item->brand_name }}</td> 
                  <td>{{ $item->type_name }}</td>
                  <td>{{ number_format($item->sale_price, 2) }}</td> 
                  <td>
                    @if($item->status) 
                      <span class="badge bg-success"> มีสินค้า </span>
                    @else
                      <span class="badge bg-danger"> สินค้าหมด </span>
                    @endif
                  </td>
                  <td>
                    <a href="/backend/viewproduct/{{ $item->id }}"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                    &nbsp;
                    <a href="/backend/editproduct/{{ $item->id }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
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

{{-- สคริปต์ AJAX โหลดหมวดหมู่ตามประเภทสินค้า (/backend/get_category) และตั้งค่า DataTable --}}
<script>
  function type_change(id) {
    $.ajax({  
      type: 'post', 
      dataType: 'json',
      url: "/backend/get_category",
      async: false,
      data:{
        _token: "{{ csrf_token() }}",
        id:id.value
      },
      success:function(response){
        //console.log(response[0]['name']);        
        $("#product_category_id").empty();
        var option = $('<option></option>').attr("value", "").text("ทั้งหมด");
        $("#product_category_id").append(option);

        $.each( response, function( key, value ) {
          //console.log( key + ": " + value );
          var option = $('<option></option>').attr("value", value['id']).text(value['name']);
          $("#product_category_id").append(option);
        });
        
      }
    });
  }
  $( document ).ready(function() {
    
    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  });
</script>

@endsection