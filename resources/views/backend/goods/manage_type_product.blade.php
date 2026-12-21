
{{--
  ไฟล์: resources/views/backend/goods/manage_type_product.blade.php
  หน้าที่: หน้าจัดการประเภทสินค้าและดูตัวอย่างพื้นหลัง Sidebar หน้าเว็บ (/products) พร้อมฟอร์มเพิ่มประเภทใหม่
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.goods._tabs, backend.goods._type_style_editor
  Route ที่เกี่ยวข้อง: POST /backend/type_update, /backend/edit_type_product/{id}, /backend/delete_type_product/{id}
  ตัวแปรที่รับเข้ามา: $items
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/dropzone.js"></script>
@include('backend.goods._tabs')

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">เพิ่ม/แก้ไข ประเภทสินค้า</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">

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
            
            @if ($errors->any())
                <div class=" alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif 

            {{-- ตารางรายการประเภทสินค้าพร้อมตัวอย่างสี/พื้นหลัง Sidebar หน้า /products --}}
            <div class="table-responsive mb-4">
              <table class="table table-sm table-striped table-hover table-bordered mb-0">
                <thead>
                  <tr>
                    <th style="width: 48px">#</th>                  
                    <th>ประเภท</th>
                    <th>ตัวอย่างพื้นหลัง Sidebar (/products)</th>                    
                    <th style="width: 160px">Action</th>
                  </tr>
                </thead>
                <tbody>              
                  @foreach($items as $key=>$item)
                  @php
                    $rowEffectiveStyle = method_exists($item, 'effectiveSidebarStyle')
                      ? $item->effectiveSidebarStyle()
                      : trim((string) ($item->sidebar_style ?? ''));
                  @endphp                      
                  <tr>
                    <td>{{ $key + 1 }}</td>
                    <td class="font-weight-bold">{{ $item->name }}</td>
                    <td>
                      <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <span
                          class="d-inline-flex align-items-center px-2 py-1"
                          style="border-radius: 6px; font-size: 12px; min-width: 120px; justify-content: space-between; background-color: #bebebe57; color: #1a1a1a; {{ $rowEffectiveStyle }}">
                          <span>{{ $item->name }}</span>
                          <span style="background: #f5f5f5; color: #222; border-radius: 4px; padding: 1px 6px; font-size: 10px; margin-left: 8px;">แสดง</span>
                        </span>
                        @if($rowEffectiveStyle !== '')
                          <code class="dr-code text-muted" style="font-size: 11px;">{{ \Illuminate\Support\Str::limit($rowEffectiveStyle, 60) }}</code>
                        @else
                          <span class="text-muted" style="font-size: 12px;">ค่าเริ่มต้น (สีเทา)</span>
                        @endif
                      </div>
                    </td>                    
                    <td>
                      <a href="/backend/edit_type_product/{{ $item->id }}" class="text-warning">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                      </a>  &nbsp;
                      <a href="/backend/delete_type_product/{{ $item->id }}" class="text-danger">
                        <i class="fa-solid fa-trash-can"></i> Delete
                      </a>                      
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <hr class="my-4">
            <h5 class="font-weight-bold mb-3">
              <i class="fa-solid fa-palette mr-1 text-success"></i> เพิ่มประเภทสินค้าใหม่ &amp; ตั้งค่าพื้นหลัง Sidebar
            </h5>

            {{-- เรียกใช้ตัวแก้ไขประเภทสินค้าและสไตล์พื้นหลัง Sidebar แบบโหมด create --}}
            @include('backend.goods._type_style_editor', [
              'editorMode' => 'create',
              'formAction' => '/backend/type_update',
              'allTypes' => $items,
            ])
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


<style>
.input-error{
  outline: 1px solid red;
}
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

<script>
  

  $( document ).ready(function() {
    
    
  
  });
</script>

@endsection