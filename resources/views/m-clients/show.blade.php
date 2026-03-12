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
                        <h3 class="card-title">{!! $variables['judul'] !!}</h3>
                        <div class="float-right">
                            <a href="{{ route('clients.index') }}"><button class="btn btn-secondary">List</button></a>
                            <a href="{{ route('clients.edit', $data->id) }}"><button class="btn btn-secondary">Edit</button></a>
                            <a href="{{ route('clients.destroy', $data->id) }}" data='delete' onclick="notificationBeforeDelete(event, this)"><button class="btn btn-secondary">{{ $data->delete_flag ? 'Active' : 'Inactive' }}</button></a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <table class="table table-striped">
                                <tr>
                                    <th width="10%">Code</th>
                                    <td width="35%">{{ $data->code }}</td>
                                    <th width="10%">Balance</th>
                                    <td width="35%">{{ number_format($data->balance, 0, ',', '.') }} {{ $data->balance_updated ? ' (Updated ' . $data->balance_updated . ')' : '' }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $data->name }}</td>
                                    <th> Channel PA Customer ID</th>
                                    <td>{{ $data->pa_customer_id }}</td>
                                </tr>
                                <tr>
                                    <th>PIC</th>
                                    <td>{{ $data->pic }}</td>
                                    <th> Channel Integration ID</th>
                                    <td>{{ $data->channel_integration_id }}</td>
                                </tr>
                                <tr>
                                    <th>PIC Phone</th>
                                    <td>{{ $data->pic_phone }}</td>
                                    <th>Channel Account Name</th>
                                    <td>{{ $data->channel_account_name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $data->email }}</td>
                                    <th>Channel Phone Number</th>
                                    <td>{{ $data->channel_phone_number }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $data->address }}</td>
                                    <th> Channel Sender Name</th>
                                    <td>{{ $data->channel_sender_name }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>{{ $data->status }}</td>
                                    <th> Channel Sender Email</th>
                                    <td>{{ $data->channel_sender_email }}</td>
                                </tr>
                                <tr>
                                    <th>Non Inactive Date</th>
                                    <td>{{ $data->non_inactive_date }}</td>
                                    <th> Channel API Token</th>
                                    <td>{{ $data->channel_api_token }}</td>
                                </tr>
                                <tr>
                                    <th>Created By</th>
                                    <td>{{ $data->creator->fullname ?? '' }} ({{ $data->created_at }})</td>
                                    <th>Updated By</th>
                                    <td>{{ $data->modificator ? $data->modificator->fullname . ' (' . $data->updated_at . ')' : '' }}</td>
                                </tr>

                            </table>
                        </div>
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
@endsection