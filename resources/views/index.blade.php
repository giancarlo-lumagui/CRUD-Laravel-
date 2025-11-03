@extends('layouts.default')


@vite('resources/css/index.css')


@section('header')

@endsection

@section('main')
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <form action="{{ route('login') }}" method="POST" id="formData" class="border shadow p-5 rounded">
            @csrf
            <h3 class="text-center m-3">CRUD System</h3>
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <bi class="bi bi-envelope"></bi>
                </span>
                <input type="text" name="email" id="email" value="{{ old('email') }}" class="form-control" placeholder="Enter your email">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <bi class="bi bi-key"></bi>
                </span>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password">
            </div>
            <div class="mb-3">
                <button class="btn btn-secondary">Login</button>
            </div>
            <div class="reg-section mb-3">
                <sub>Don't have an account?</sub> <br>
                <sub><a href="{{ route('register') }}">Register here</a></sub>
            </div>
        </form>
    </div>
@endsection