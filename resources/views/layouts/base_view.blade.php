<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- crsf untuk ajax yg tidak pakai form -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SISAPP</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/select2/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/fontawesome-free/css/all.min.css')}}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/toastr/toastr.min.css')}}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('assets/adminlte/dist/css/adminlte.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">

    <!-- jQuery -->
    <script src="{{asset('assets/adminlte/plugins/jquery/jquery.min.js')}}"></script>

    <!-- FONTAWESOME NEW -->
    <script src="https://kit.fontawesome.com/35d1b73af8.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        @include('layouts/partials/navbar')
        @include('layouts/partials/sidebar')

        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-left">
                                @yield('title')
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
            @include('layouts.partials.messages')
            @yield('content')
            <div id="loaderaditdinda" style="display: none;">
                Loading...
            </div>
        </div>
        @include('layouts/partials/footer')
    </div>
    <style>
        #loaderaditdinda {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            text-align: center;
            padding-top: 20%;
        }

        #loaderaditdinda i {
            font-size: 50px;
            color: #007bff;
            /* Ganti warna sesuai kebutuhan */
        }
    </style>


    <!-- Bootstrap 4 -->
    <script src="{{asset('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{asset('assets/adminlte/plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/jszip/jszip.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/pdfmake/pdfmake.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/pdfmake/vfs_fonts.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/toastr/toastr.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/select2/js/select2.full.min.js')}}"></script>
    <!-- AdminLTE App -->
    <script src="{{asset('assets/adminlte/dist/js/adminlte.min.js')}}"></script>
    <script src="{{asset('assets/adminlte/plugins/jquery-validation/jquery.validate.min.js')}}"></script>
    <script>
        $(function() {
            $('.select2').select2();
            $('[data-toggle="tooltip"]').tooltip()
            $('#id_data_table_view').DataTable({
                paging: false,
                searching: false,
                info: false,
                lengthChange: false,
                ordering: false,
                buttons: ["copy", "csv", "excel", "pdf", "print"],
                dom: 'B'
            });

            // Flatpickr init
            flatpickr(".calendar-picker-date", {
                dateFormat: "Y-m-d"
            });

            flatpickr(".calendar-picker-datetime", {
                enableTime: true,
                time_24hr: true,
                enableSeconds: true,
                dateFormat: "Y-m-d H:i:S", // <--- ini format sesuai permintaan
            });

            // $(document).on('keypress', '.hanya_angka', function(e) {
            //     if (e.which < 48 || e.which > 57) {
            //         e.preventDefault();
            //     }
            // });
            $(document).on('input', '.hanya_angka', function(e) {
                let value = $(this).val();

                // Hilangkan semua karakter selain angka
                value = value.replace(/\D/g, '');

                // Jika nilai lebih dari atau sama dengan 10.000 (panjang ≥ 5), format dengan koma
                if (value.length >= 5) {
                    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }

                $(this).val(value);
            });

            $('a[href]').on('click', function(e) {
                const target = $(this).attr('target');
                const href = $(this).attr('href');
                const data = $(this).attr('data');

                if (target !== '_blank' && !href.startsWith('javascript:') && href !== '#' && data !== 'back' && data !== 'delete') {
                    $('#loaderaditdinda').show();
                }
            });
        })

        function notificationBeforeDelete(event, el) {
            event.preventDefault();
            Swal.fire({
                icon: 'question',
                text: 'Are you sure you want to proceed with this action?',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#delete-form").attr('action', $(el).attr('href'));
                    $("#delete-form").submit();
                }
            })
        }

        function notificationBeforeBack(event, el) {
            event.preventDefault(); // Cegah navigasi langsung

            Swal.fire({
                icon: 'question',
                text: 'The form will be deleted, are you sure you want to exit?',
                showCancelButton: true,
                confirmButtonText: 'Yes, no problem',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Arahkan ke link tujuan
                    window.location.href = el.getAttribute('href');
                }
                // Jika dibatalkan, tidak melakukan apa-apa
            });

            return false; // Untuk berjaga-jaga, pastikan tidak langsung lanjut
        }
    </script>
</body>

</html>