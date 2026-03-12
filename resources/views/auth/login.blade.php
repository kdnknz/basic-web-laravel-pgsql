<?php
$error3 = false;
if (Session::get('noready')) {
    $error3 = Session::get('noready');
}
$error1 = false;
$error2 = false;
if ($errors->getBag('default')->first()) {
    if ($errors->getBag('default')->first() == 88) {
        $error1 = 'Username or Email not found!';
    } else if ($errors->getBag('default')->first() == 99) {
        $error2 = 'Wrong password!';
    }
}  ?>
@extends('layouts.auth-master')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background-color: #f4f6f9;">
    <div class="shadow-lg rounded p-4" style="background-color: white; width: 100%; max-width: 400px;">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <form method="post" action="{{ route('login.perform') }}">
            @csrf


            <div class="text-center mb-3">
                <img src="{{ asset('assets/logo/sislogo.png') }}" alt="Logo" height="57">
                <div class="brand-text font-weight-light mt-1">Strat-up laravel adminlte SIS</div>
            </div>

            <h1 class="h4 mb-4 text-center fw-bold">Login</h1>

            @if($error3)
            <div class="alert alert-danger">{{ $error3 }}</div>
            @endif

            <div class="form-group form-floating mb-3">
                <input type="text" class="form-control" name="username" value="{{ Session::get('username') }}" placeholder="Username" required autofocus>
                <label for="floatingName">Email or Username</label>
                @if ($error1)
                <small class="text-danger">{{ $error1 }}</small>
                @endif
            </div>
            <div class="form-group form-floating mb-3 position-relative">
                <input type="password" class="form-control" name="password" id="password" value="{{ Session::get('password') }}" placeholder="Password" required>
                <label for="floatingPassword">Password</label>

                <!-- Icon mata kanan -->
                <span onclick="togglePassword()" class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;">
                    <i class="fas fa-eye" id="toggleIcon"></i>
                </span>

                @if ($error2)
                <small class="text-danger">{{ $error2 }}</small>
                @endif
            </div>
            <div class="d-flex justify-content-between mb-3">
                <!-- <a href="#" class="text-decoration-none small">Register</a> -->
                <!-- <a href="#" class="text-decoration-none me-3 small">Forgot Password?</a> -->
            </div>

            <button class="w-100 btn btn-primary mb-3" type="submit">Login</button>

            <div class="text-center mb-5"></div>



            <p class="text-muted text-center small mb-0">@include('auth.partials.copy')</p>
        </form>
    </div>
</div>

<script>
    let isSubmitting = false;
    document.querySelector('form').addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }
        isSubmitting = true;
        const loader = document.getElementById('loaderaditdinda');
        if (loader) loader.style.display = 'block';
    });

    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection