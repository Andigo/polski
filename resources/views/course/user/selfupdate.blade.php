@extends('layouts.base')
@section('title', 'Личный кабинет')
@section('content')
<a class="back-btn" href="{{ route('cabinet') }}">Назад</a>
<section class="upd"> 
    <h2>Редактирование данных</h2>
    <form method="POST" action="{{route('selfUpdate', $curr)}}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="upd-input">
            <label>Имя</label>
            <input type="text" name="name"  value="{{ $curr -> name }}" required autofocus
            @error('name')
                style="color:red"
            @enderror>        
        </div>
        @error('name')
            <div class="upd-error" style="color:red">{{$message}}</div>
        @enderror
        <div class="upd-input">
            <label>Email</label>
            <input type="email" name="email"
            value="{{ $curr -> email }}" required
            @error('email')
                style="color:red"
            @enderror>
        </div>
        @error('email')
             <div class="upd-error" style="color:red">{{$message}}</div>
        @enderror
        <div class="upd-input">
            <label>Телефон</label>
            <input type="tel" name="phone"
            value="{{ $curr -> phone }}" 
            @error('phone')
                style="color:red"
            @enderror> 
        </div>
        @error('phone')
            <div class="upd-error" style="color:red">{{$message}}</div>
        @enderror
        <div class="upd-input">
            <label>Пароль</label>
            <input type="password" name="password"
            value="{{ $curr -> password }}" required
            @error('password')
                style="color:red"
            @enderror>         
        </div>
        @error('password')
                <div class="upd-error" style="color:red">{{$message}}</div>
            @enderror
        <button type="submit">
            Редактировать
        </button>
    </form>    
</section>
@endsection