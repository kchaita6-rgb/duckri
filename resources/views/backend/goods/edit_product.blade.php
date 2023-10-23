
@extends('backend.layouts.dashboard') 
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/dropzone.js"></script>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">แก้ไขข้อมูลสินค้า</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item active">{{ $model }}</li>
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
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">ID: #0001</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          <form action="/backend/product_update" method="post" enctype="multipart/form-data" >
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" class="form-control" value="{{ $name }}" readonly placeholder="กรุณากรอกชื่อสินค้า">
              </div>
              <div class="form-group">
                <label>จำนวนต่อหน่วย <code>(*number only)</code></label>
                <input type="text" class="form-control" value="1" placeholder="กรุณากรอกจำนวนต่อหน่วย">
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">ประเภทสินค้า </label>
                <select class="custom-select rounded-0">
                  <option>ระบบอัตโนมัติ</option>
                  <option>ระบบเครื่องจักร</option>
                  <option>เครื่องมือและอุปกรณ์ในโรงงาน</option>
                  <option>Sensor & Vision</option>
                  <option>เครื่องมือเครื่องจักร machining tools</option>
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">หมวดหมู่ </label>
                <select class="custom-select rounded-0">
                  <option>Circuit breaker</option>
                  <option>Switch/Lamp</option>
                  <option>Electronice</option>
                  <option>Sensor & Vision</option>
                  <option>Relay</option>
                  <option>อื่นๆ</option>
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Brand </label>
                <select class="custom-select rounded-0">
                  <option>Mitsubishi			</option>		
                  <option>Delta			    </option>
                  <option>SMC		            </option>
                  <option>Keyence			    </option>
                  <option>Panasonic			</option>
                  <option>Festo		        </option>
                  <option>Omron				</option>		
                  <option>CKD		            </option>
                  <option>Allen bradley		</option>	
                  <option>Proface			    </option>
                  <option>Airtac		        </option>
                  <option>Rockwell automation	</option>		
                  <option>Samkoon				</option>	
                  <option>Siemens				</option>		
                  <option>Vertex		        </option>
                  <option>ABB			        </option>
                  <option>KUKA				</option>	
                  <option>Schneider			</option>
                  <option>DOOSAN			    </option>
                  <option>Mitutoyo		    </option>
                  <option>Fuji			    </option>
                  <option>FANUC			    </option>
                  <option>Insize		        </option>
                  <option>Haco			    </option>
                  <option>Yaskawa             </option>
                  <option>Nachi			    </option>
                  <option>Kycors		        </option>
                  <option>Azbil				</option>		
                  <option>Sumitomo		    </option>
                  <option>MOXA				</option>	
                  <option>IDEC			    </option>
                  <option>Ewon			    </option>
                  <option>YG turn		        </option>
                  <option>LINK			    </option>
                  <option>Kennametal		    </option>
                  <option>JJLAP				</option>				
                  <option>Helukabel           </option>
                  <option>YAZAKI				</option>	
                  <option>NYX Cable			</option>					
                  <option>Meanwell			</option>
                  <option>Leadshine			</option>		
                  <option>RS					</option>			
                </select>
              </div>
              <div class="form-group col-9">
                <label>Model</label>
                <input type="text" class="form-control" value="{{ $model }}" placeholder="กรุณาใส่ชื่อ model">
              </div>
              <div class="form-group col-9">
                <label>ราคาก่อนลด <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="240" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              <div class="form-group col-9">
                <label>ราคาหลังลด <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="180" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              
              <div class="form-group col-9">
                <label>เกี่ยวกับสินค้านี้</label>
                <input type="text" class="form-control" value="" placeholder="กรุณาใส่ช้อมูลเกี่ยวกับสินค้านี้">
              </div>
              <hr>              
              <div class="row">
                <div class="col-sm-6">
                  <!-- textarea -->
                  <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" rows="3" placeholder="Enter ..."></textarea>
                  </div>
                </div>              
              </div>
              
              <!-- radio -->
              <div class="form-group">
                <label>สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" name="customRadio" checked>
                  <label for="customRadio1" class="custom-control-label">มีสินค้า</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2" name="customRadio">
                  <label for="customRadio2" class="custom-control-label">สินค้าหมด</label>
                </div>         
              </div>

              <a href="/backend/add_img_product">อัพโหลดรูปสินค้า</a> , 
              <a href="/backend/add_img_product">อัพโหลดรูป specification</a>
              <hr>
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพสินค้าทั้งหมด</label>                        
                <div class="">
                  @for($i = 1; $i <= $image_amount; $i++)
                  <div>
                    <strong>{{ $model }}_{{ $i }}.png</strong>
                    <img data-toggle="modal" data-target="#image_model_{{ $i }}" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/products/{{ $model }}/{{ $model }}_{{ $i }}.png" alt="Product Image">
                    <a href="#" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>           
                  </div>
                  
                  @endfor   
                  
                </div>                                   
              </div>
              <!-- END img item -->
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพ specification</label>                        
                <div class="">
                  @for($i = 1; $i <= $spec_amount; $i++)
                  <div>
                    <strong>{{ $model }}_{{ $i }}.png</strong>
                    <img data-toggle="modal" data-target="#image_spec_model_{{ $i }}" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/products/{{ $model }}/{{ $model }}_spec_{{ $i }}.png" alt="Product Image">
                    <a href="#" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>           
                  </div>
                  
                  @endfor   
                  
                </div>                                   
              </div>
              <!-- END img item -->
            </div>
            <!-- /.card-body -->

            
            
            <div class="card-footer">
              <button type="submit" class="btn btn-primary">บันทึก</button>
            </div>
          </form>
        </div>
        <!-- /.card --> 
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    
  </div>
  <!-- /.container-fluid -->
</div>


@for($i = 1; $i <= $image_amount; $i++)
<div class="modal fade" id="image_model_{{ $i }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $model }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/products/{{ $model }}/{{ $model }}_{{ $i }}.png" class="product-image" alt="{{ $model }}">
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
@endfor

@for($i = 1; $i <= $spec_amount; $i++)
<div class="modal fade" id="image_spec_model_{{ $i }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $model }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/products/{{ $model }}/{{ $model }}_spec_{{ $i }}.png" class="product-image" alt="{{ $model }}">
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
@endfor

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