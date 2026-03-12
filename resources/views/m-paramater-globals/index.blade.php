@extends('layouts/base_view')
@section('title')
{!! $variables['header_routes'] !!}
@endsection
@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table id="tblPeran" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="25%">Key</th>
                                    <th width="25%">Value</th>
                                    <th width="50%">Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($parameter_globals as $key => $data)
                                <tr>
                                    <td> <a href="{{ route('parameter_globals.edit', $data->id) }}"> {{ $data->key }} </a></td>
                                    <td>{{ $data->value }}</td>
                                    <td>{{ $data->description }}</td>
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
        $("#tblPeran").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#tblPeran_wrapper .col-md-6:eq(0)');
    });
</script>
<!-- /.content -->
@endsection