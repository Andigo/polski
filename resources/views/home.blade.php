@extends('layouts.base')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Сообщение') }}</div>
                <div class="login">
                    @if (session('status'))
                        <div class="login-label" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    {{ __('Вы успешно вошли на сайт!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
