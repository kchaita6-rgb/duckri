{{-- หน้าฟอร์มแก้ไขข้อมูลผู้ติดต่อ (Contacts CRUD - Edit) — ส่งข้อมูลไป ContactController@update --}}
@extends('frontend.layouts.default') 

@section('content')
    {!! Form::open(['action' =>['ContactController@update',$data->id], 'method' => 'PUT','files'=>true])!!}

        <div class="col-md-6">

			 <div class="form-group required">
				{!! Form::label("NAME") !!}
				{!! Form::text("name", $data->name ,["class"=>"form-control","required"=>"required"]) !!}
			</div>

			 <div class="form-group required">
				{!! Form::label("EMAIL") !!}
				{!! Form::text("email", $data->email ,["class"=>"form-control","required"=>"required"]) !!}
			</div>

			 <div class="form-group required">
				{!! Form::label("PHONE") !!}
				{!! Form::text("phone", $data->phone ,["class"=>"form-control","required"=>"required"]) !!}
			</div>

            <div class="well well-sm clearfix">
                <button class="btn btn-success pull-right" title="Save" type="submit">Update</button>
				<a href="/contacts" class="btn btn-danger pull-right">Back</a>
            </div>
        </div>

    {!! Form::close() !!}
@endsection