@extends('layouts.base')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">{{ __('Подтверждение пароля') }}</div>
            <div class="login">
                {{ __('Чтобы продолжить, подтвердите свой пароль.') }}
                    <form method="POST" class="login-form" action="{{ route('password.confirm') }}">
                        @csrf
                        <div class="row mb-3">
                            <label for="password" class="login-label">{{ __('Пароль') }}</label>
                            <input id="password" type="password" class="login-input" @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="login-btn">
                                    {{ __('Подтвердите пароль') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="login-reg" href="{{ route('password.request') }}">
                                        {{ __('Забыли пароль?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        
</div>
@endsection
