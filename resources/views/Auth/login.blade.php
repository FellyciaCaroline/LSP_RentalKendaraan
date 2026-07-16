@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-lg-10">

            <div class="card shadow border-0 rounded-4">

                <div class="row g-0">

                    <div class="col-md-6 text-white d-flex flex-column justify-content-center align-items-center p-5" style="background-color: #212529;">

                        <h1 class="fw-bold">RentRide</h1>

                        <p>Vehicle Rental System</p>

                    </div>

                    <div class="col-md-6 p-5">

                        <h3 class="mb-4">Login</h3>

                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">

                            @csrf

                            <div class="mb-3">
                                <label>Email</label>

                                <input type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email') }}">
                            </div>

                            <div class="mb-3">
                                <label>Password</label>

                                <input type="password"
                                    name="password"
                                    class="form-control">
                            </div>

                            <button class="btn btn-primary w-100" style="background-color: #212529;">
                                Login
                            </button>

                        </form>

                        <hr>

                        <p class="text-center">

                            Belum punya akun?

                            <a href="{{ route('register') }}">
                                Daftar

                            </a>

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection