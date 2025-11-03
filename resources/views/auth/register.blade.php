@extends('layouts.default')


@vite('resources/css/register.css')


@section('header')
@endsection

@section('main')
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <form action="{{ route('register') }}" method="POST" id="formData" class="border shadow p-5 rounded">
            @csrf
            <h3 class="text-center m-3">CRUD System</h3>
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <bi class="bi bi-person"></bi>
                </span>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" placeholder="Enter your name">
            </div>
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
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <bi class="bi bi-key"></bi>
                </span>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm your password">
            </div>
            <div class="mb-3">
                <button class="btn btn-secondary">Register</button>
            </div>
            <div class="reg-section mb-3">
                <sub>Already have an account?</sub> <br>
                <sub><a href="{{ url('/') }}">Login here</a></sub>
            </div>
            @if ($errors->any())
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>
    </div>
@endsection