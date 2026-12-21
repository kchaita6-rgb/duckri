{{-- หน้าตารางแสดงรายชื่อผู้ติดต่อทั้งหมด (Contacts CRUD - Index) พร้อมปุ่มสร้าง แก้ไข ลบ และแบ่งหน้า --}}
@extends('frontend.layouts.default') 
@section('content')
<div class="col-md-12">

    <div class="table-responsive">
        <h1>Contacts</h1>
        <a href="/contacts/create" class="btn btn-success">Create</a>
        <table class="table table-bordered table-condensed table-striped">
            <thead>

                <th>ID</th>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
                <th>ACTION</th>
            </thead>

            <tbody>
                @foreach($data as $row)
                <tr>

                    <td>{{$row->id }}</td>
                    <td>{{$row->name }}</td>
                    <td>{{$row->email }}</td>
                    <td>{{$row->phone }}</td>
                    <td>
                        <a href="{{ route('contacts.edit', $row->id)}}" class="btn btn-primary">Edit</a>

                        <form action="{{ route('contacts.destroy', $row->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
    <div>
        <?php echo $data->render(); ?>
    </div>
</div>

@endsection