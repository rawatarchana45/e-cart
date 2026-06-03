@extends('app.app')

@section('content')
    <section class="remote">
        <div class="add">
            <img src="{{ asset('web/images/login-bg.png') }}" alt="" width="80%" hight="200px">
        </div>
        <div class="slide">
            <h2>Log in to Exclusive</h2>
            <p>Enter your detalis below</p>
            <br>
            <form action="{{ route('auth.login') }}" method="post" class="form">
                @csrf
                <input type="email" name ="email"placeholder="Email or phone Number"
                    value="{{ old('Emeil or phone number') }}">
                @error('email')
                    <span>{{ $message }}</span>
                @enderror
                <br> <br>

                <input type="text" name="password" placeholder="password" value="{{ old('password') }}">
                @error('password')
                    <span>{{ $message }}</span>
                @enderror

                <div class="formbutton">
                  <a href="{{route('pages.dashborad')}}"><button class="loginpagebuttonss">login</button></a>
                    <h5>Forget password</h5>
                </div>
            </form>
        </div>
    </section>
@endsection

