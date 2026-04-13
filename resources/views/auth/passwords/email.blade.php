@extends('layouts.base')
@section('title', "Сбросить пароль")
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">{{ __('Сброс пароля') }}</div>
        <div class="login">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                 </div>
            @endif
            <form method="POST" class="login-form" action="{{ route('password.email') }}">
                @csrf
                    <label for="email" class="login-label">{{ __('Введите Email') }}</label>
                    <input id="email" type="email" class="login-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                <div class="row mb-0">
                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="login-btn">
                            {{ __('Отправить ссылку для сброса пароля') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
