
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">รายการสินค้า</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">รายการสินค้า</li>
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
        <div class="alert alert-success alert-dismissable" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> บันทึก</h5>
            <p class="mb-0">{!! session()->get('red_status') !!}</p>
        </div>
        @enderror    
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการสินค้าในคลัง</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">ประเภทสินค้า </label>
                <select class="custom-select rounded-0" id="type" onchange="getCategory()">
                  @foreach($type as $key => $item)
                  <option value="{{ $key }}">{{ $item }}</option>
                  @endforeach 
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">หมวดหมู่ </label>
                <select class="custom-select rounded-0" id="category">
                  @foreach($category as $key => $item)
                  <option value="{{ $key }}">{{ $item }}</option>
                  @endforeach 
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
            </div>
            <a href="/backend/listproduct" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i>ค้นหา</a>
            <hr>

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
                @for ($i = 1; $i < 16; $i++)  
                @if($i % 2 == 0)                                
                <tr>
                  <td>{{ $i }}</td>
                  <td>High Power Igniter</td>
                  <td>S7200A200-GHR</td>
                  <td>Flame Safeguard system</td> 
                  <td>Sensor & Vision</td>
                  <td>{{ number_format(180, 2) }}</td> 
                  <td><span class="badge bg-success"> มีสินค้า </span></td>
                  <td>
                    <a href="/backend/viewproduct/1"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                    &nbsp;
                    <a href="/backend/editproduct/1"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
                  </td>
                </tr>    
                @else
                <tr>
                  <td>{{ $i }}</td>
                  <td>Temperature Sensor Ultra-Compact digital Radiation</td>
                  <td>FTH50K</td>
                  <td>Keyence</td>    
                  <td>เครื่องมือและอุปกรณ์ในโรงงาน </td>       
                  <td>{{ number_format(540, 2) }}</td>       
                  <td><span class="badge bg-success"> มีสินค้า </span></td>
                  <td>
                    <a href="/backend/viewproduct/2"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                    &nbsp;
                    <a href="/backend/editproduct/2"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
                  </td>
                </tr> 
                @endif         
                @endfor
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

<script>
  function getCategory() {
    var myType = document.getElementById("type").value;  
    
    /* Remove all options from the select list */
    $('#category').empty();

    /* Insert the new ones from the array above */
    if(myType == 1) {
      $("#category").html(""
      + "<option>HMI</option>"
      + "<option>PLC</option>"
      + "<option>Collaborative Robots</option>"
      + "<option>IOT</option>"
      + "<option>Servo / Stepping /Invertor</option>"
      + "<option>Mobile Robots</option>"
      + "<option>Cable</option>"
      );
    }else if(myType == 2){
      $("#category").html(""
      + "<option>นิวเมติกส์ pneumatic</option>"
      + "<option>เครื่องมือเสริม CNC</option>"
      + "<option>เครื่องลับ tools</option>"
      + "<option>อุปกรณ์การวัด</option>"
      + "<option>เครื่องมือเครื่องจักร machining tools</option>"
      );
    }
    else if(myType == 3){
      $("#category").html(""
      + "<option>Circuit breaker</option>"
      + "<option>Switch/Lamp</option>"
      + "<option>Electronice</option>"
      + "<option>Power Supply</option>"
      + "<option>Relay</option>"
      + "<option>อื่นๆ</option>"
      );
    }
    else if(myType == 4){
      $("#category").html(""
      + "<option>Photo Sensor</option>"
      + "<option>Proximity</option>"
      + "<option>Limit switch</option>"
      + "<option>Sefety Sensor</option>"
      + "<option>Noise filter</option>"
      + "<option>Temp sensor</option>"
      + "<option>Flow sensor</option>"
      );
    }else{
      $("#category").html(""
      + "<option>All</option>"
      );
    }
  }

  $( document ).ready(function() {
    
    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  });
</script>

@endsection