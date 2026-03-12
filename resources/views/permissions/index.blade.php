@extends('layouts/base_view')
@section('title')
<li class="breadcrumb-item">Configurations</li>
<li class="breadcrumb-item active">Permissions</li>
@endsection
@section('content')
<!-- Main content -->

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-1 mr">
                                <a href="{{ route('permissions.create') }}" class="btn btn-outline-primary btn-block"><i class="fa-solid fa-plus"></i> Add </a>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="tblPermissions" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Permission Name</th>
                                    <th scope="col" width="15%">Source</th>
                                    <th scope="col" width="10%" class='text-center'>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permissions as $permission)
                                <tr>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->guard_name }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-outline-warning btn-xs" data-toggle="tooltip" data-placement="top" title="Edit {{$permission->name}}?">
                                            <i class="fas fa-edit btn-xs"></i>
                                        </a>
                                        <a href="{{ route('permissions.destroy', $permission->id) }}" class="btn btn-outline-danger btn-xs" data-toggle="tooltip" data-placement="top" title="Delete {{$permission->name}}?">
                                            <i class="fas fa-remove btn-xs"></i>
                                        </a>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot> </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</section>
<script>
    $(function() {
        $("#tblPermissions").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#tblPermissions_wrapper .col-md-6:eq(0)');


    });
</script>

<script>


</script>
<!-- /.content -->
@endsection