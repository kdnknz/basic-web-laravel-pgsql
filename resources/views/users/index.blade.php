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
                    <div class="card-header">

                        <div class="row">
                            <div class="col-md-1 mr">
                                <a href="{{ route('users.create') }}" class="btn btn-outline-primary btn-block"><i class="fa-solid fa-plus"></i> Add</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="id_data_table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Username</th>
                                    <th>Fullname</th>
                                    <th>Email</th>
                                    <th width="15%">Created</th>
                                    <th scope="col" width="6%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<form action="" id="delete-form" method="post">
    @method('delete')
    @csrf
</form>
<script>
    $(function() {
        $('#id_data_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("users.index") }}',
            columns: [{
                    data: 0,
                    name: 'no',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 1,
                    name: 'username'
                },
                {
                    data: 2,
                    name: 'fullname'
                },
                {
                    data: 3,
                    name: 'email'
                },
                {
                    data: 4,
                    name: 'created_at'
                },
                {
                    data: 5,
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip(); // Re-initialize tooltip setiap kali tabel di-redraw
            }
        }).buttons().container().appendTo('#id_data_table_wrapper .col-md-6:eq(0)');

    });
</script>
@endsection