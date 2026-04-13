@extends('layouts.admin')

@section('title', empty($category) ? 'Новый класс' : 'Редактирование класса')
@section('content')
    <form  method="POST" class="p-3"
        @isset($category)
            action="{{route('categories.update', $category)}}"
        @else
            action="{{route('categories.store')}}"
        @endisset
        enctype="multipart/form-data" method="POST">
        @csrf
        @isset($category)
            @method('PUT')
        @endisset
        <div class="form-group">
            <label for="title_input">Название</label>
            <input type="text" class="form-control" id="title_input" name="title"
                value="{{old('title', isset($category) ? $category -> title : '')}}" required>
            @error('title')
                <div class="badge rounded-pill bg-danger">{{$message}}</div>
            @enderror
        </div>        
        <div class="form-group">
            <label for="order_sel">Порядковый номер</label>
            <select class="form-control" id="order_sel" name="order" required>
                <option
                    @if(empty($category))
                        selected
                    @endif
                        disabled>
                         Выберите номер
                </option>
                @forelse($numbers as $number)
                    @if(old('order') == $number)
                        <option value="{{ $number }}" selected>
                            {{$number}}
                        </option>
                    @else
                        <option value="{{$number}}"
                            @if (isset($category) && $category->order == $number)
                                selected
                            @endif
                            >
                            {{$number}}
                        </option>
                    @endif
                    @empty
                        <option value="" disabled>Нет номеров</option>
                    @endforelse
            </select>
                @error('order')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
        </div> 
        <div class="form-group">
            <label for="order_sel">Класс Bootstrap</label>
            <select class="form-control" id="order_sel" name="boot_class" required>
                <option 
                    @if(empty($category))
                        selected
                    @endif
                        disabled>
                         Выберите класс
                </option>
                @forelse($bclasses as $bclass)
                    @if(old('boot_class') == $bclass)
                        <option class="alert alert-{{ $bclass }}" value="{{ $bclass }}" selected>
                            {{$bclass}}
                        </option>
                    @else
                        <option value="{{$bclass}}"
                            @if (isset($category) && $category->boot_class == $bclass)
                                selected
                            @endif
                            >
                            {{$bclass}}
                        </option>
                    @endif
                @empty
                    <option value="" disabled>Нет классов</option>
                @endforelse
            </select>
                @error('boot_class')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
        </div> 
        <div class="form-group">
            <label for="myColor" class="form-label">Цвет категории (на сайте)</label>
            <input type="color" class="form-control form-control-color" id="myColor" 
            value="{{old('color', isset($category) ? $category -> color : '#FF0000')}}" 
            title="Выберите цвет" name="color">
        </div>     
        <button class="btn btn-primary m-2" type="submit">
            @isset($category)
                Изменить
            @else
                Добавить
            @endisset
        </button>
    </form>       
  <script>

  </script>
@endsection
