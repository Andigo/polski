@extends('layouts.base')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">{{ __('Сбросить пароль') }}</div>
            <div class="login">
                <form method="POST" class="login-form" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}"> 
                    <div class="login-container">                 
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <input id="email" type="email" class="login-input @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                        <label for="email" class="login-label">{{ __('Email') }}</label>
                    </div> 
                    <div class="login-container">                           
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                        <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Пароль') }}</label>
                    </div>
                    <div class="login-container">
                        <input id="password-confirm" type="password" class="login-input" name="password_confirmation" required autocomplete="new-password">
                        <label for="password-confirm" class="login-label">{{ __('Confirm Password') }}</label>
                    </div>
                    <button type="submit" class="login-btn">
                        {{ __('Сбросить пароль') }}
                    </button>
                </form>
            </div>
    </div>        
</div>
@endsection
