@extends('app.app')
@section('css')
    <style>
        .alert {
            background: rgb(68 236 174);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            width: 100%;
            font-size: 16px;
            hight: 30px;
            color: black;
            margin: 15px 0px !important;
        }
    </style>
@endsection
@section('content')
    <section class="remote">

        <div class="add">
            <img src="{{ asset('web/images/login-bg.png') }}" alt="" width="80%" hight="200px">
        </div>
        <div class="slide">
            <div class="">
                <h1>Registration</h1>
                <p>Enter your detalis below</p>
                <br>

                @if (session()->has('message'))
                    <p class="alert">
                        {{ session()->get('message') }}
                    </p>
                @endif
                <form action="{{ route('auth.register') }}" method="post" class="form">
                    @csrf
                    <input type="text" name ="name" pLaceholder="name" value="{{ old('name') }}">
                    @error('name')
                        <span>{{ $message }}</span>
                    @enderror
                    <br> <br>

                    <input type="text" name ="phone_no" placeholder=" phone" value="{{ old('phone_no') }}">
                    @error('phone_no')
                        <span>{{ $message }}</span>
                    @enderror
                    <br> <br>
                    <div>

                        <input type="text" name ="email" placeholder="email" value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <span>{{ $message }}</span>
                    @enderror
                    <br>

                    <div>

                        <input type="text" name ="address"placeholder="address" value="{{ old('address') }}">
                    </div>
                    @error('address')
                        <span>{{ $message }}</span>
                    @enderror
                    <br>


                    <input type="text" name ="password" placeholder="password" value="{{ old('password') }}">
                    @error('password')
                        <span>{{ $message }}</span>
                    @enderror

                    <button class="loginbutton" type="submit">Register</button>
                </form>

            </div>
        </div>

    </section>
@endsection
