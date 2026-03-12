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
                            <a href="{{ route('users.index') }}"><button class="btn btn-secondary">List</button></a>
                            <a href="{{ route('users.edit',$data->id) }}"><button class="btn btn-secondary">Edit</button></a>
                            @if($data->id == $logged_user_id)
                            <a href="{{ route('users.edit-my-account',$data->id) }}"><button class="btn btn-secondary">Edit My Account</button></a>
                            <a href="{{ route('users.change-password', $data->id) }}">
                                <button class="btn btn-secondary">Change Password</button>
                            </a>
                            @else
                            <a href="{{ route('users.reset-password', $data->id) }}">
                                <button class="btn btn-secondary">Reset Password</button>
                            </a>
                            <a href="{{ route('users.destroy',$data->id) }}" onclick="notificationBeforeDelete(event, this)"><button class="btn btn-secondary">Delete</button></a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <table class="table table-striped">
                                <tr>
                                    <th width="10%">Username</th>
                                    <td width="40%">{{$data->username}}</td>
                                </tr>
                                <tr>
                                    <th>Fullname</th>
                                    <td>{{$data->fullname}}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{$data->email}}</td>
                                </tr>
                                <tr>
                                    <th>Telephone</th>
                                    <td>{{$data->telephone}}</td>
                                </tr>
                                <tr>
                                    <th>Created By</th>
                                    <td>{{$data->creator->fullname}} ({{$data->created_at}})</td>
                                </tr>
                                <tr>
                                    <th>Updated By</th>
                                    <td>
                                        {{ $data->modificator ? $data->modificator->fullname . ' (' . $data->updated_at . ')' : '' }}
                                    </td>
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