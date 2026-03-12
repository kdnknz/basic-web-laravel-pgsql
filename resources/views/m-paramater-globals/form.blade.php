@extends('layouts/base_view')
@section('title')
{!! $variables['header_routes'] !!}
@endsection
@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title">{!! $variables['judul'] !!}</h3>
                    </div>
                    <div class="card-body">
                        <form id="formID" method="post" action="{{ route('parameter_globals.store', $data->id) }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="version" value="{{$data->version}}">
                            <div class="row">
                                <div class="form-group form-floating mb-3 col-md-6">
                                    <input value="{{ old('key', $data->key ?? null) }}" type="text" class="form-control" name="key" placeholder="" required readonly>
                                    <label for="key">Key</label>
                                    @if ($errors->has('key'))
                                    <span class="text-danger text-left">{{ $errors->first('key') }}</span>
                                    @endif
                                </div>
                                <div class="form-group form-floating mb-3 col-md-6">
                                    <input value="{{ old('value', $data->value ?? '') }}" type="text" class="form-control" name="value" placeholder="" required>
                                    <label for="value">Value</label>
                                    @if ($errors->has('value'))
                                    <span class="text-danger text-left">{{ $errors->first('value') }}</span>
                                    @endif
                                </div>
                                <div class="form-group form-floating mb-3 col-md-12">
                                    <input value="{{ old('description', $data->description ?? '') }}" type="text" class="form-control" name="description" placeholder="" required>
                                    <label for="description">Description</label>
                                    @if ($errors->has('description'))
                                    <span class="text-danger text-left">{{ $errors->first('description') }}</span>
                                    @endif
                                </div>
                            </div>

                            <button type="submit" class="btn btn-outline-primary"><i class="fa-regular fa-floppy-disk"></i> Save</button>
                            <a href="{{ route('parameter_globals.index') }}" class="btn btn-outline-secondary" data='back' onclick="return notificationBeforeBack(event, this);">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function() {
        var isSubmitting = false;
        $('#formID').validate({
            rules: {
                // Tambahkan rules kalau mau validasi sisi client juga
            },
            messages: {
                // Pesan custom untuk validasi
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                if (isSubmitting) return false;

                isSubmitting = true;
                $('#loaderaditdinda').show();

                $.ajax({
                        type: "POST",
                        url: $(form).attr('action'), // Gunakan attribute action dari form
                        data: $(form).serialize(), // Kirim seluruh isi form
                        dataType: "json",
                    })
                    .done(function(data) {
                        Swal.fire({
                            icon: data[0],
                            text: data[1],
                            showCancelButton: false,
                            confirmButtonColor: '#6c757d',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed && data[0] == 'success') {
                                window.location.href = "{{ route('parameter_globals.index') }}";
                            }
                        });
                    })
                    .fail(function(xhr) {
                        let errorText = "Please contact the relevant team or try again.";

                        // Jika status 422 dan ada errors
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorText = '';

                            for (const key in errors) {
                                if (errors.hasOwnProperty(key)) {
                                    errorText += `<strong>${key}</strong> : ${errors[key].join(', ')}<br>`;
                                }
                            }
                        } // Jika ada pesan error umum (misalnya 403, 500, dsb)
                        else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorText = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: "error",
                            title: "Validation Failed",
                            html: errorText, // <- pakai html, bukan text
                            confirmButtonColor: '#6c757d',
                            confirmButtonText: 'OK'
                        });
                    })
                    .always(function() {
                        isSubmitting = false;
                        $('#loaderaditdinda').hide();
                    });
            }
        });
    });


    function handleAdd() {
        const select = document.getElementById('itemIdSelect');
        const selectedValue = select.value;

        const selectedText = select.options[select.selectedIndex]?.text;

        if (!selectedValue) {
            alert('Please select an item first.');
            return;
        }

        const tableBody = document.querySelector('#tblDetail tbody');

        // Cek apakah client_id sudah pernah ditambahkan 
        const itemIndex = $('#tblDetail tbody tr').length;
        const row = document.createElement('tr');

        for (let index = 0; index < itemIndex; index++) {
            if (tableBody.querySelector(`input[name="items[${index}][client_id]"][value="${selectedValue}"]`)) {
                alert('data has already been added.');
                return;
            }
        }


        row.innerHTML = `
        <td>
            <button type="button" class="btn btn-outline-danger btn-xs" onclick="this.closest('tr').remove();"> 
                <i class="fas fa-remove"></i>
            </button>
        </td> 
        <td>
            ${selectedText}
            <input type="hidden" name="items[${itemIndex}][client_id]" value="${selectedValue}" required>
        </td> 
        <td>
            <input type="number" name="items[${itemIndex}][rates]" min="0" class="form-control hanya_angka" required>
        </td>`;

        tableBody.appendChild(row);
        select.value = '';
        $(select).trigger('change'); // reset select2
    }
</script>

@endsection