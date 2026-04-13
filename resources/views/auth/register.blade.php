@extends('layouts.base')
@section('title', 'Регистрация')
@section('content')
<div class="container">
    <a href = "{{ url()->previous()  }}">Назад</a>
    <div class="card">
        <div class="card-header">
            @yield('title')
        </div>
        <div class="login">
            <form method="POST" class="login-form" action="{{ route('register') }}">
                @csrf
                <div class="login-container">
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <input id="name" type="text" class="login-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    <label for="name" class="login-label">{{ __('Имя') }}</label>
                </div>
                <div class="login-container">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <input id="email" type="email" class="login-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                    <label for="email" class="login-label">{{ __('Email') }}</label>
                </div>
                <div class="login-container">
                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <input id="phone" type="tel" class="login-input @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" autocomplete="tel">
                    <label for="phone" class="login-label">{{ __('Телефон') }}</label>
                </div>
                <div class="login-container">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <input id="password" type="password" class="login-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    <label for="password" class="login-label">{{ __('Пароль') }}</label>
                </div>
                <div class="login-container">
                    <input id="password-confirm" type="password" class="login-input" name="password_confirmation" required autocomplete="new-password">
                    <label for="password-confirm" class="login-label">{{ __('Подтверждение пароля') }}</label>
                </div>
                <button type="submit" class="login-btn">
                    {{ __('Зарегистрироваться') }}
                </button>
                <a href="{{route('login')}}" class="login-reg">
                    {{__('Вход')}}
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
