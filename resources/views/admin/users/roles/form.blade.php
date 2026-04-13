@extends('layouts.admin')

@section('title', empty($role) ? 'Новая роль' : 'Редактирование роли')
@section('content')
    <form  method="POST" class="p-3"
        @isset($role)
            action="{{route('roles.update', $role)}}"
        @else
            action="{{route('roles.store')}}"
        @endisset
        enctype="multipart/form-data" method="POST">
        @csrf
        @isset($role)
            @method('PUT')
        @endisset
        <div class="form-group">
            <label for="title_input">Название</label>
            <input type="text" class="form-control" id="title_input" name="title"
                value="{{old('title', isset($role) ? $role -> title : '')}}" required>
            @error('title')
                <div class="badge rounded-pill bg-danger">{{$message}}</div>
            @enderror
        </div>        
        <button class="btn btn-primary m-2" type="submit">
            @isset($role)
                Изменить
            @else
                Добавить
            @endisset
        </button>
    </form>       
  <script>

  </script>
@endsection