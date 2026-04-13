@extends('layouts.base')
@section('title', "Верификация email")
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">{{ __('Проверка email') }}</div>
            <div class="login">
                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        {{ __('Ссылка на новую верификацию была отправлена вам на email.') }}
                    </div>
                @endif
                {{ __('Проверьте почту мы отправили вам ссылку на верификацию.') }}
                {{ __('Если сообщение не пришло, ') }},
                <form class="login-form" method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="login-btn">{{ __('Нажмите для повторной отправки.') }}</button>.
                </form>
            </div>        
     </div>        
</div>
@endsection
