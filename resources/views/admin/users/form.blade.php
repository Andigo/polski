@extends('layouts.admin')
@section('title', empty($user) ? 'Новый пользователь' : 'Редактирование данных пользователя')
@section('content')
<form  method="POST" class="p-a d-flex flex-column align-items-center mt-3 "
    @isset($user)
        action="{{route('users.update', $user)}}"
    @else
        action="{{route('users.store')}}"
    @endisset
    enctype="multipart/form-data">
    @csrf
    @isset($user)
        @method('PUT')
    @endisset

    <div class="form-group w-50 marked" >
        <label>Имя</label>
        <input class="form-control" type="text" placeholder="Введите имя и фамилию" name="name"
        value="{{old('name', isset($user) ? $user -> name : '')}}" required autofocus>
        @error('name')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="form-group w-50">
        <label>Эл. почта</label>
        <input class="form-control" type="email" placeholder="Введите e-mail" name="email"
        value="{{old('email', isset($user) ? $user -> email : '')}}" required>
        @error('email')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="form-group w-50">
        <label>Телефон</label>
        <input class="form-control" type="tel" placeholder="Введите номер телефона" name="phone"
        value="{{old('phone', isset($user) ? $user -> phone : '')}}">
        @error('phone')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="form-group w-50">
        <label>Пароль</label>
        <input class="form-control" type="password" placeholder="Введите пароль" name="password"
        value="{{old('password', isset($user) ? $user -> password : '')}}" required>
        @error('password')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="form-group w-50">
        <label for="order_sel">Роль пользователя</label>
        <select class="form-control" id="role_sel" name="role_id" required>
            <option
                @if(empty($user))
                    selected
                @endif
                    disabled>
                     Выберите роль
            </option>
            @forelse($roles as $role)
                @if(old('role_id') == $role->id)
                    <option value="{{ $role->id }}" selected>
                        {{$role->title}}
                    </option>
                @else
                    <option value="{{$role->id}}"
                        @if (isset($user) && $user->role_id == $role->id)
                            selected
                        @endif
                        >
                        {{$role->title}}
                    </option>
                @endif
                @empty
                    <option value="" disabled>Нет ролей</option>
                @endforelse
        </select>
            @error('role_id')
                <div class="badge rounded-pill bg-danger">{{$message}}</div>
            @enderror
    </div>

    <button type="submit" class="btn btn-primary mt-3 w-25">
        @isset($user)
            Сохранить изменения
        @else
            Создать пользователя
        @endisset
    </button>

</form>
@endsection