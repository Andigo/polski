@extends('layouts.base')
@section('title', 'Вход на сайт')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            @yield('title')
        </div>	
            <div class="login">
                <div class="login-switcher">
                    <div class="login-switcher-email" id="sw-email">По электронной почте</div>
                    <div class="login-switcher-phone" id="sw-phone">По номеру телефона</div>
                </div>
                <form method="POST" action="{{ route('login') }}" class="login-form">							
                    @csrf	
                    <div class="login-container sw-email">                        
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <input id="email" type="email" class="login-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" autofocus required>
                        <label for="email" class="login-label">{{__("Эл. почта")}}</label>
                    </div>	
                    <div class="login-container sw-phone d-none">                        
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <input id="phone" type="tel" class="login-input @error('phone') is-invalid @enderror"  value="{{ old('phone') }}" autocomplete="tel">
                        <label for="phone" class="login-label">{{__("Телефон")}}</label>
                    </div>
                    <div class="login-container">                       
                        @error('paasword')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <input id="password" type="password" class="login-input" @error('password') is-invalid @enderror name="password" required autocomplete="current-password">
                        <label for="password" class="login-label">{{__("Пароль")}}</label>
                    </div>	
                    <div class="login-container">
                        <div class="col-md-6 offset-md-4">
                            <div class="form-check">	
                                <label class="form-check-label switch" for="remember">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <div class="slider round"></div>
                                </label>
                                <span class="form-check-text">{{__("Запомнить меня")}}</span>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="login-btn">
                       {{__("Войти")}} 
                    </button>
                    <a href="{{route('register')}}" class="login-reg">{{__('Регистрация')}}</a>
                    <a href="{{URL::to('/')}}" class="login-main">{{ __("На главную страницу") }}</a>
                    @if (Route::has('password.request'))
                        <a class="btn btn-link login-forgot" href="{{ route('password.request') }}">
                                {{__("Забыли пароль?")}}
                        </a>
                     @endif	
                    </form>						
                </div>
            </div>
        </div>
        <script>
            // Доработка кастомизованного чекбокса
            document.querySelector('.form-check-text').onclick = function(){
                var checkbox = document.querySelector('.form-check-input');
                checkbox.checked = !checkbox.checked;
            }

            // ОБработчик нажатий переключателя входа 
            document.querySelector('.login-switcher').onclick = function(e){
                var phone_field = document.querySelector('.sw-phone');
                var email_field = document.querySelector('.sw-email');
                switch (e.target.getAttribute('id')) {
                    case 'sw-email':
                    if(email_field.classList.contains('d-none')){
                        email_field.classList.remove('d-none')
                        }
                        if(!phone_field.classList.contains('d-none')){
                            phone_field.classList.add('d-none');
                        }
                        phone_field.querySelector('input').setAttribute('name', '');
                        phone_field.querySelector('input').removeAttribute('required');
                        phone_field.querySelector('input').removeAttribute('autofocus');
                        email_field.querySelector('input').setAttribute('name', 'email');
                        email_field.querySelector('input').setAttribute('required', '')
                        email_field.querySelector('input').setAttribute('autofocus', '');
                    break;
                
                    case "sw-phone":
                        if(phone_field.classList.contains('d-none')){
                            phone_field.classList.remove('d-none')
                        }
                        if(!email_field.classList.contains('d-none')){
                            email_field.classList.add('d-none');
                        }
                        email_field.querySelector('input').setAttribute('name', '');
                        email_field.querySelector('input').removeAttribute('required');
                        email_field.querySelector('input').removeAttribute('autofocus');
                        phone_field.querySelector('input').setAttribute('name', 'phone');
                        phone_field.querySelector('input').setAttribute('required', '');
                        phone_field.querySelector('input').setAttribute('autofocus', '');
                    break;
                }
            }
        </script>	
@endsection
